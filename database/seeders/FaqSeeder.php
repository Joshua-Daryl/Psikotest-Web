<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'category' => 'Umum',
                'question_id' => 'Apakah surat keterangan psikologi dari PsikoNusa sah dan dapat diverifikasi?',
                'question_en' => 'Are psychological certificates issued by PsikoNusa official and verifiable?',
                'answer_id' => 'Ya. Setiap surat keterangan dan laporan ditinjau serta ditandatangani oleh Psikolog ber-SIPP aktif dan dilengkapi nomor dokumen unik serta QR Code yang mengarah ke halaman verifikasi publik kami.',
                'answer_en' => 'Yes. Every certificate and report is reviewed and signed by a licensed psychologist (active SIPP) and includes a unique document number plus a QR code linking to our public verification portal.',
                'sort_order' => 1,
            ],
            [
                'category' => 'CPMI',
                'question_id' => 'Berapa lama hasil pemeriksaan psikologi CPMI diterbitkan?',
                'question_en' => 'How long does it take to issue the CPMI psychological certificate?',
                'answer_id' => 'Setelah Anda menyelesaikan seluruh bagian tes, hasil masuk ke antrean psikolog penanggung jawab. Sesuai SLA kami, dokumen diterbitkan maksimal dalam 6 jam kerja (atau di bawah 3 jam untuk paket Premium Live Proctor).',
                'answer_en' => 'Once you complete all sections, your session is queued for psychologist review. Under our SLA, documents are issued within 6 business hours (or under 3 hours for Premium Live Proctor).',
                'sort_order' => 2,
            ],
            [
                'category' => 'Teknis & Pengawasan',
                'question_id' => 'Bagaimana jika koneksi internet terputus saat mengerjakan tes?',
                'question_en' => 'What happens if my internet connection drops during the exam?',
                'answer_id' => 'Sistem menyimpan setiap jawaban secara otomatis maksimal dalam 2 detik ke server. Jika koneksi terputus sementara, Anda dapat masuk kembali dan melanjutkan sesi dari jawaban terakhir selama total waktu belum habis.',
                'answer_en' => 'Every answer is auto-saved within 2 seconds. If your connection drops temporarily, simply log back in and resume from your last saved answer while your timer remains active.',
                'sort_order' => 3,
            ],
            [
                'category' => 'Pembayaran',
                'question_id' => 'Metode pembayaran apa saja yang didukung?',
                'question_en' => 'Which payment methods are supported?',
                'answer_id' => 'Kami mendukung QRIS, Virtual Account bank nasional, e-Wallet (GoPay/OVO/DANA/ShopeePay) melalui Midtrans/Xendit, serta Kartu Kredit/PayPal bagi peserta yang sudah berada di luar negeri.',
                'answer_en' => 'We support QRIS, Indonesian Virtual Accounts, e-Wallets via Midtrans/Xendit, as well as Credit Cards and PayPal for overseas participants.',
                'sort_order' => 4,
            ],
            [
                'category' => 'Privasi & UU PDP',
                'question_id' => 'Bagaimana keamanan data KTP dan hasil psikologi saya?',
                'question_en' => 'How are my KTP identity data and psychological results protected?',
                'answer_id' => 'Seluruh trafik menggunakan HTTPS/TLS, NIK dan nomor paspor dienkripsi saat disimpan (AES-256), foto identitas & PDF disimpan di private S3 storage, dan kami mematuhi UU PDP No. 27 Tahun 2022 termasuk hak akses, koreksi, dan penghapusan data.',
                'answer_en' => 'All traffic runs over HTTPS/TLS, sensitive identifiers are encrypted at rest (AES-256), files are kept in private S3 storage, and we comply with Indonesia Personal Data Protection Law (UU PDP No. 27/2022).',
                'sort_order' => 5,
            ],
        ];

        foreach ($items as $item) {
            Faq::updateOrCreate(
                ['question_id' => $item['question_id']],
                $item + ['is_active' => true]
            );
        }
    }
}
