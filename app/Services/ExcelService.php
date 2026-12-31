<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\ParticipantCategory;
use App\Enums\UserRole;
use App\Models\Order;
use App\Models\Participant;
use App\Models\Partner;
use App\Models\TestPackage;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Reader\CSV\Reader as CsvReader;
use OpenSpout\Reader\XLSX\Reader as XlsxReader;
use OpenSpout\Writer\CSV\Writer as CsvWriter;
use OpenSpout\Writer\XLSX\Writer as XlsxWriter;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Bulk Excel/CSV import for partners (FR-08, FR-58) and export for admins (FR-55).
 */
class ExcelService
{
    public function __construct(
        private readonly PaymentGatewayService $payments,
        private readonly AuditService $audit,
    ) {}

    public function importPartnerParticipants(string $filePath, string $extension, Partner $partner, TestPackage $package, bool $useCreditTerm = false): array
    {
        $rows = $this->readRows($filePath, strtolower($extension));
        $imported = 0;
        $errors = [];
        $headerSkipped = false;

        foreach ($rows as $rowIndex => $cells) {
            if (! $headerSkipped) {
                $headerSkipped = true;
                continue;
            }

            $name = trim((string) ($cells[0] ?? ''));
            $email = strtolower(trim((string) ($cells[1] ?? '')));
            $whatsapp = trim((string) ($cells[2] ?? ''));
            $nik = preg_replace('/\D+/', '', (string) ($cells[3] ?? '')) ?? '';
            $dob = trim((string) ($cells[4] ?? ''));
            $country = trim((string) ($cells[5] ?? 'Taiwan'));
            $program = trim((string) ($cells[6] ?? 'Pekerja Migran / Formal'));
            $passport = trim((string) ($cells[7] ?? ''));
            $categoryRaw = strtolower(trim((string) ($cells[8] ?? 'cpmi')));

            if ($name === '' || $email === '' || strlen($nik) !== 16) {
                $errors[] = "Baris {$rowIndex}: Nama, email, atau NIK 16 digit tidak valid.";
                continue;
            }

            $category = ParticipantCategory::tryFrom($categoryRaw) ?? ParticipantCategory::CPMI;

            try {
                DB::transaction(function () use ($partner, $package, $useCreditTerm, $name, $email, $whatsapp, $nik, $dob, $country, $program, $passport, $category, &$imported) {
                    $user = User::firstOrCreate(
                        ['email' => $email],
                        [
                            'name' => $name,
                            'whatsapp' => $whatsapp ?: '628'.random_int(100000000, 999999999),
                            'role' => UserRole::PARTICIPANT,
                            'partner_id' => $partner->id,
                            'password' => Hash::make(Str::random(12)),
                            'whatsapp_verified_at' => now(),
                            'is_active' => true,
                        ]
                    );

                    $nikHash = hash('sha256', $nik);
                    $participant = Participant::firstOrCreate(
                        ['nik_hash' => $nikHash],
                        [
                            'user_id' => $user->id,
                            'partner_id' => $partner->id,
                            'nik_encrypted' => $nik,
                            'passport_encrypted' => $passport ?: null,
                            'full_name_ktp' => $name,
                            'date_of_birth' => $dob ?: '1995-01-01',
                            'category' => $category,
                            'destination_country' => $country,
                            'program_type' => $program,
                            'pdp_consent_at' => now(),
                            'pdp_consent_ip' => request()?->ip(),
                        ]
                    );

                    $orderStatus = ($useCreditTerm && $partner->allow_credit_term)
                        ? OrderStatus::CREDIT_TERM
                        : OrderStatus::PENDING;

                    $order = Order::create([
                        'order_code' => 'ORD-MTR-'.now()->format('ymd').'-'.strtoupper(Str::random(5)),
                        'participant_id' => $participant->id,
                        'test_package_id' => $package->id,
                        'partner_id' => $partner->id,
                        'currency' => 'IDR',
                        'exchange_rate' => 1,
                        'amount_idr' => $package->price_idr,
                        'amount_charged' => $package->price_idr,
                        'status' => $orderStatus,
                        'payment_gateway' => $orderStatus === OrderStatus::CREDIT_TERM ? 'partner_term' : null,
                        'terms_accepted' => true,
                        'terms_accepted_at' => now(),
                        'due_date' => $orderStatus === OrderStatus::CREDIT_TERM ? now()->addDays($partner->payment_term_days) : null,
                    ]);

                    if ($orderStatus === OrderStatus::CREDIT_TERM) {
                        $partner->increment('quota_used');
                        $partner->increment('outstanding_balance', (float) $package->price_idr);
                        $this->payments->ensureExamSessionExists($order);
                    }

                    $imported++;
                });
            } catch (\Throwable $e) {
                $errors[] = "Baris {$rowIndex} ({$email}): {$e->getMessage()}";
            }
        }

        $this->audit->log(
            'partner.bulk_import',
            $partner,
            "Mitra {$partner->organization_name} mengimpor {$imported} peserta (".count($errors).' gagal).'
        );

        return ['imported' => $imported, 'errors' => $errors];
    }

    public function exportParticipants(Collection $participants, string $format = 'xlsx'): StreamedResponse
    {
        $filename = 'peserta-psikonusa-'.now()->format('Ymd-His').'.'.($format === 'csv' ? 'csv' : 'xlsx');

        return response()->streamDownload(function () use ($participants, $format) {
            $writer = $format === 'csv' ? new CsvWriter() : new XlsxWriter();
            $writer->openToFile('php://output');

            $writer->addRow(Row::fromValues([
                'ID',
                'Nama KTP',
                'Email',
                'WhatsApp',
                'NIK (Masked)',
                'Kategori',
                'Negara Tujuan',
                'Program',
                'Mitra',
                'Status Bayar Terakhir',
                'Status Tes Terakhir',
                'Psikolog',
                'Tanggal Daftar',
            ]));

            foreach ($participants as $p) {
                $latestOrder = $p->orders->sortByDesc('id')->first();
                $latestSession = $p->examSessions->sortByDesc('id')->first();

                $writer->addRow(Row::fromValues([
                    $p->id,
                    $p->full_name_ktp,
                    $p->user?->email ?? '-',
                    $p->user?->whatsapp ?? '-',
                    $p->masked_nik,
                    $p->category->label(),
                    $p->destination_country,
                    $p->program_type,
                    $p->partner?->organization_name ?? 'Mandiri',
                    $latestOrder?->status?->label() ?? '-',
                    $latestSession?->status?->label() ?? '-',
                    $p->assignedPsychologist?->name ?? '-',
                    $p->created_at?->format('Y-m-d H:i') ?? '-',
                ]));
            }

            $writer->close();
        }, $filename, [
            'Content-Type' => $format === 'csv'
                ? 'text/csv; charset=UTF-8'
                : 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    private function readRows(string $filePath, string $extension): array
    {
        $reader = $extension === 'csv' ? new CsvReader() : new XlsxReader();
        $reader->open($filePath);

        $rows = [];
        $line = 1;
        foreach ($reader->getSheetIterator() as $sheet) {
            foreach ($sheet->getRowIterator() as $row) {
                $rows[$line++] = array_map(fn ($cell) => $cell->getValue(), $row->getCells());
            }
            break;
        }
        $reader->close();

        return $rows;
    }
}
