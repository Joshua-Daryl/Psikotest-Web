<?php

namespace App\Services;

use App\Enums\DocumentStatus;
use App\Models\Document;
use App\Models\TestResult;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class DocumentService
{
    public function __construct(
        private readonly StorageService $storage,
        private readonly AuditService $audit,
        private readonly WhatsAppService $whatsApp,
    ) {}

    public function issueDocument(TestResult $result, User $signer, ?string $documentType = null, ?Document $replaces = null): Document
    {
        return DB::transaction(function () use ($result, $signer, $documentType, $replaces) {
            $result->loadMissing(['participant.user', 'session.package', 'psychologist.psychologistProfile']);
            $signer->loadMissing('psychologistProfile');

            $type = $documentType ?: $result->participant->category->defaultDocumentType();
            if ($result->session->package->is_bilingual && ! $documentType) {
                $type = 'full_report_bilingual';
            }

            $language = match ($type) {
                'full_report_en' => 'en',
                'full_report_bilingual' => 'id_en',
                default => 'id',
            };

            $prefix = config('psikonusa.documents.prefix', 'PKN/PSI');
            $seq = str_pad((string) (Document::count() + 1), 5, '0', STR_PAD_LEFT);
            $docNumber = "{$prefix}/".now()->format('Y/m')."/{$seq}";
            $verificationCode = strtoupper(Str::random(4).'-'.Str::random(4).'-'.Str::random(4));
            $verifyUrl = route('documents.verify', ['code' => $verificationCode]);

            $qrSvgBase64 = $this->generateQrBase64($verifyUrl);
            $issuedAt = now();
            $validUntil = now()->addMonths((int) config('psikonusa.documents.validity_months', 6));

            $view = match ($type) {
                'full_report_en', 'full_report_bilingual', 'full_report_id' => 'pdf.assessment-report',
                default => 'pdf.certificate-cpmi',
            };

            $pdfBytes = Pdf::loadView($view, [
                'result' => $result,
                'participant' => $result->participant,
                'package' => $result->session->package,
                'session' => $result->session,
                'signer' => $signer,
                'profile' => $signer->psychologistProfile,
                'institution' => config('psikonusa.institution'),
                'documentNumber' => $docNumber,
                'verificationCode' => $verificationCode,
                'verifyUrl' => $verifyUrl,
                'qrSvgBase64' => $qrSvgBase64,
                'issuedAt' => $issuedAt,
                'validUntil' => $validUntil,
                'language' => $language,
            ])->setPaper('a4', 'portrait')->output();

            $sha256 = hash('sha256', $pdfBytes);
            $filename = Str::slug(str_replace('/', '-', $docNumber)).'.pdf';
            $pdfPath = $this->storage->storePrivateBytes("documents/{$result->participant_id}/{$filename}", $pdfBytes, 'application/pdf');

            $document = Document::create([
                'document_number' => $docNumber,
                'verification_code' => $verificationCode,
                'test_result_id' => $result->id,
                'participant_id' => $result->participant_id,
                'signed_by' => $signer->id,
                'document_type' => $type,
                'language' => $language,
                'status' => $replaces ? DocumentStatus::REISSUED : DocumentStatus::ISSUED,
                'pdf_path' => $pdfPath,
                'sha256_hash' => $sha256,
                'issued_at' => $issuedAt,
                'valid_until' => $validUntil,
                'replaces_document_id' => $replaces?->id,
            ]);

            $this->audit->log(
                $replaces ? 'document.reissued' : 'document.issued',
                $document,
                "Dokumen {$docNumber} diterbitkan oleh {$signer->name}."
            );

            $this->notifyParticipantReady($document);

            return $document;
        });
    }

    public function revokeAndReissue(Document $document, User $admin, string $reason, bool $reissue = true): ?Document
    {
        $document->update([
            'status' => DocumentStatus::REVOKED,
            'revoked_by' => $admin->id,
            'revoked_at' => now(),
            'revocation_reason' => $reason,
        ]);

        $this->audit->log(
            'document.revoked',
            $document,
            "Dokumen {$document->document_number} dibatalkan oleh {$admin->name}. Alasan: {$reason}"
        );

        if (! $reissue) {
            return null;
        }

        return $this->issueDocument(
            $document->result,
            $document->signer,
            $document->document_type,
            $document
        );
    }

    private function generateQrBase64(string $url): string
    {
        try {
            $svg = QrCode::format('svg')->size(150)->margin(1)->generate($url);

            return 'data:image/svg+xml;base64,'.base64_encode($svg);
        } catch (\Throwable $e) {
            return '';
        }
    }

    private function notifyParticipantReady(Document $document): void
    {
        $user = $document->participant->user;
        $verifyUrl = $document->verification_url;
        $downloadUrl = route('documents.download', $document->id);

        $waMessage = "Halo {$document->participant->full_name_ktp},\n"
            ."Dokumen psikologi resmi Anda sudah TERBIT & dapat diunduh.\n"
            ."No. Dokumen: {$document->document_number}\n"
            ."Kode Verifikasi: {$document->verification_code}\n"
            ."Unduh PDF: {$downloadUrl}\n"
            ."Cek Keaslian: {$verifyUrl}";

        $this->whatsApp->send($user->whatsapp, $waMessage, 'document_ready', $user);

        try {
            Mail::raw($waMessage, function ($mail) use ($user, $document) {
                $mail->to($user->email)->subject("Dokumen Psikologi Siap Diunduh - {$document->document_number}");
            });
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
