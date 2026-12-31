<?php

namespace Database\Seeders;

use App\Enums\ParticipantCategory;
use App\Enums\QuestionType;
use App\Models\Question;
use App\Models\ScoringNorm;
use App\Models\TestPackage;
use App\Models\TestSection;
use Illuminate\Database\Seeder;

class TestPackageAndQuestionSeeder extends Seeder
{
    public function run(): void
    {
        $cpmiStd = TestPackage::updateOrCreate(
            ['code' => 'CPMI-STD'],
            [
                'slug' => 'pemeriksaan-psikologi-cpmi-standar',
                'name_id' => 'Pemeriksaan Psikologi CPMI/PMI Standar',
                'name_en' => 'Standard CPMI/PMI Psychological Screening',
                'target_category' => ParticipantCategory::CPMI,
                'description_id' => 'Paket asesmen psikologi resmi untuk Calon Pekerja Migran Indonesia (CPMI) sesuai acuan pemeriksaan kesiapan kerja luar negeri. Dilengkapi pengawasan kamera otomatis, tinjauan psikolog ber-SIPP, dan Surat Keterangan Psikologi ber-QR Code.',
                'description_en' => 'Official psychological screening package for Indonesian Migrant Workers (CPMI) with automated proctoring, licensed psychologist review, and QR-verified Psychological Fitness Certificate.',
                'documents_included_id' => [
                    'Surat Keterangan Psikologi Resmi (PDF)',
                    'Tanda Tangan & SIPP Psikolog Penanggung Jawab',
                    'QR Code Verifikasi Keaslian Publik',
                    'SLA Penerbitan Maksimal 6 Jam Kerja',
                ],
                'documents_included_en' => [
                    'Official Psychological Fitness Certificate (PDF)',
                    'Licensed Psychologist Signature & SIPP',
                    'Public QR Code Verification',
                    'Maximum 6-Hour Issuance SLA',
                ],
                'price_idr' => 275000,
                'duration_minutes' => 45,
                'is_bilingual' => false,
                'requires_live_proctor' => false,
                'sla_hours' => 6,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        $cpmiPrem = TestPackage::updateOrCreate(
            ['code' => 'CPMI-PROCTOR'],
            [
                'slug' => 'pemeriksaan-psikologi-cpmi-live-proctor',
                'name_id' => 'Pemeriksaan Psikologi CPMI Premium (Live Proctor)',
                'name_en' => 'Premium CPMI Psychological Assessment (Live Proctor)',
                'target_category' => ParticipantCategory::CPMI,
                'description_id' => 'Direkomendasikan untuk negara tujuan dengan standar ketat (Jepang, Korea Selatan, Taiwan, Eropa). Mencakup pemantauan langsung oleh proctor/psikolog, wawancara singkat tindak lanjut bila diperlukan, dan Surat Keterangan bilingual.',
                'description_en' => 'Recommended for strict destination countries (Japan, South Korea, Taiwan, Europe). Includes live proctor monitoring and bilingual official certificate.',
                'documents_included_id' => [
                    'Surat Keterangan Psikologi Resmi Bilingual (ID/EN)',
                    'Pemantauan Sesi Langsung (Live Proctoring)',
                    'Ringkasan Profil Kesiapan Kerja',
                    'Prioritas Tinjauan Psikolog (< 3 Jam)',
                ],
                'documents_included_en' => [
                    'Bilingual Official Psychological Certificate (ID/EN)',
                    'Live Proctor Session Monitoring',
                    'Work Readiness Summary',
                    'Priority Psychologist Review (< 3 Hours)',
                ],
                'price_idr' => 395000,
                'duration_minutes' => 50,
                'is_bilingual' => true,
                'requires_live_proctor' => true,
                'sla_hours' => 3,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 2,
            ]
        );

        $globalStudent = TestPackage::updateOrCreate(
            ['code' => 'STUDENT-EN'],
            [
                'slug' => 'global-student-readiness-assessment',
                'name_id' => 'Asesmen Kesiapan Studi Luar Negeri (Bilingual EN/ID)',
                'name_en' => 'International Student Readiness Assessment (EN/ID)',
                'target_category' => ParticipantCategory::STUDENT,
                'description_id' => 'Dirancang untuk pelajar dan penerima beasiswa yang akan studi ke luar negeri. Mengukur ketahanan adaptasi lintas budaya, manajemen stres akademik, penalaran logis, dan menghasilkan laporan lengkap berbahasa Inggris.',
                'description_en' => 'Designed for Indonesian students and scholarship awardees heading abroad. Measures cross-cultural adaptability, academic stress resilience, logical reasoning, with a comprehensive English PDF report.',
                'documents_included_id' => [
                    'Laporan Asesmen Psikologi Lengkap Bahasa Inggris (PDF)',
                    'Versi Ringkasan Bahasa Indonesia',
                    'Rekomendasi Strategi Adaptasi Studi',
                    'QR Code Verifikasi Internasional',
                ],
                'documents_included_en' => [
                    'Full Psychological Assessment Report in English (PDF)',
                    'Indonesian Executive Summary',
                    'Personalized Cross-Cultural Adaptation Notes',
                    'International QR Code Verification',
                ],
                'price_idr' => 450000,
                'duration_minutes' => 50,
                'is_bilingual' => true,
                'requires_live_proctor' => false,
                'sla_hours' => 6,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 3,
            ]
        );

        $globalPro = TestPackage::updateOrCreate(
            ['code' => 'PRO-GLOBAL'],
            [
                'slug' => 'global-professional-psychological-report',
                'name_id' => 'Asesmen Profesional Global & Ekspatriat',
                'name_en' => 'Global Professional & Expatriate Assessment',
                'target_category' => ParticipantCategory::PROFESSIONAL,
                'description_id' => 'Laporan psikologi berbahasa Inggris profesional untuk keperluan relokasi kerja, visa tenaga ahli, atau seleksi perusahaan multinasional. Mencakup integritas, kepemimpinan situasional, dan stabilitas emosional.',
                'description_en' => 'Executive-grade English psychological report for global work relocation, skilled-worker visa support, or multinational hiring. Covers integrity, situational judgment, and emotional stability.',
                'documents_included_id' => [
                    'Executive Psychological Report (English & Indonesian)',
                    'Profil Kompetensi Kerja Internasional',
                    'Live Proctoring Opsional & SIPP Psikolog',
                    'QR Code Verifikasi Keaslian Publik',
                ],
                'documents_included_en' => [
                    'Executive Psychological Report (English & Indonesian)',
                    'International Work Competency Profile',
                    'Psychologist Signature, SIPP & Credentials',
                    'Public QR Verification Link',
                ],
                'price_idr' => 550000,
                'duration_minutes' => 60,
                'is_bilingual' => true,
                'requires_live_proctor' => true,
                'sla_hours' => 6,
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 4,
            ]
        );

        foreach ([$cpmiStd, $cpmiPrem, $globalStudent, $globalPro] as $pkg) {
            $this->seedSectionsForPackage($pkg);
        }
    }

    private function seedSectionsForPackage(TestPackage $pkg): void
    {
        $cog = TestSection::updateOrCreate(
            ['test_package_id' => $pkg->id, 'code' => 'LOGIKA'],
            [
                'title_id' => 'Bagian 1: Penalaran Logis & Pemecahan Masalah',
                'title_en' => 'Section 1: Logical Reasoning & Problem Solving',
                'instruction_id' => 'Pilih satu jawaban yang paling tepat dari pilihan yang tersedia. Kerjakan dengan teliti sebelum waktu bagian ini habis.',
                'instruction_en' => 'Select the single best answer from the choices provided. Work carefully before the section timer ends.',
                'dimension_key' => 'cognitive_reasoning',
                'scoring_method' => 'correct_count',
                'duration_minutes' => 15,
                'randomize_questions' => true,
                'norm_mean' => 3.5,
                'norm_sd' => 1.2,
                'weight' => 1.0,
                'sort_order' => 1,
                'is_active' => true,
            ]
        );

        $emotion = TestSection::updateOrCreate(
            ['test_package_id' => $pkg->id, 'code' => 'EMOSI'],
            [
                'title_id' => 'Bagian 2: Stabilitas Emosi & Ketahanan Stres',
                'title_en' => 'Section 2: Emotional Stability & Stress Resilience',
                'instruction_id' => 'Pilih tingkat kesesuaian pernyataan dengan diri Anda pada skala 1 (Sangat Tidak Setuju) hingga 5 (Sangat Setuju). Jawablah secara jujur.',
                'instruction_en' => 'Rate how accurately each statement describes you from 1 (Strongly Disagree) to 5 (Strongly Agree). Please respond honestly.',
                'dimension_key' => 'emotional_stability',
                'scoring_method' => 'likert_sum',
                'duration_minutes' => 15,
                'randomize_questions' => false,
                'norm_mean' => 18.0,
                'norm_sd' => 3.5,
                'weight' => 1.3,
                'sort_order' => 2,
                'is_active' => true,
            ]
        );

        $adapt = TestSection::updateOrCreate(
            ['test_package_id' => $pkg->id, 'code' => 'ADAPTASI'],
            [
                'title_id' => 'Bagian 3: Adaptabilitas Lintas Budaya & Integritas Kerja',
                'title_en' => 'Section 3: Cross-Cultural Adaptability & Integrity',
                'instruction_id' => 'Pilih sikap yang paling mencerminkan diri Anda saat berada di lingkungan kerja atau belajar baru di luar negeri.',
                'instruction_en' => 'Select the response that best reflects your attitude when working or studying in a new international environment.',
                'dimension_key' => 'adaptability_integrity',
                'scoring_method' => 'likert_sum',
                'duration_minutes' => 15,
                'randomize_questions' => false,
                'norm_mean' => 19.0,
                'norm_sd' => 3.2,
                'weight' => 1.2,
                'sort_order' => 3,
                'is_active' => true,
            ]
        );

        $this->seedNorms($cog, 'Penalaran Logis', 'Logical Reasoning');
        $this->seedNorms($emotion, 'Stabilitas Emosi', 'Emotional Stability');
        $this->seedNorms($adapt, 'Adaptabilitas & Integritas', 'Adaptability & Integrity');

        if ($cog->allQuestions()->count() === 0) {
            $cogItems = [
                [
                    'prompt_id' => 'Perhatikan deret angka berikut: 3, 6, 12, 24, ... Berapakah angka selanjutnya?',
                    'prompt_en' => 'Consider the sequence: 3, 6, 12, 24, ... What is the next number?',
                    'options' => [
                        ['key' => 'A', 'text_id' => '36', 'text_en' => '36', 'score' => 0],
                        ['key' => 'B', 'text_id' => '48', 'text_en' => '48', 'score' => 1],
                        ['key' => 'C', 'text_id' => '42', 'text_en' => '42', 'score' => 0],
                        ['key' => 'D', 'text_id' => '30', 'text_en' => '30', 'score' => 0],
                    ],
                    'correct' => 'B',
                ],
                [
                    'prompt_id' => 'Jika semua pekerja wajib memakai kartu identitas dan Sari adalah seorang pekerja, maka:',
                    'prompt_en' => 'If all workers must wear an ID badge and Sari is a worker, then:',
                    'options' => [
                        ['key' => 'A', 'text_id' => 'Sari wajib memakai kartu identitas', 'text_en' => 'Sari must wear an ID badge', 'score' => 1],
                        ['key' => 'B', 'text_id' => 'Sari tidak perlu memakai kartu identitas', 'text_en' => 'Sari does not need an ID badge', 'score' => 0],
                        ['key' => 'C', 'text_id' => 'Hanya manajer yang memakai kartu identitas', 'text_en' => 'Only managers wear ID badges', 'score' => 0],
                        ['key' => 'D', 'text_id' => 'Tidak dapat disimpulkan', 'text_en' => 'Cannot be concluded', 'score' => 0],
                    ],
                    'correct' => 'A',
                ],
                [
                    'prompt_id' => 'Sebuah shift kerja dimulai pukul 07.30 dan berlangsung selama 8 jam termasuk 30 menit istirahat. Pukul berapakah shift berakhir?',
                    'prompt_en' => 'A work shift starts at 07:30 and lasts 8 hours including a 30-minute break. What time does it end?',
                    'options' => [
                        ['key' => 'A', 'text_id' => '14.30', 'text_en' => '14:30', 'score' => 0],
                        ['key' => 'B', 'text_id' => '15.00', 'text_en' => '15:00', 'score' => 0],
                        ['key' => 'C', 'text_id' => '15.30', 'text_en' => '15:30', 'score' => 1],
                        ['key' => 'D', 'text_id' => '16.00', 'text_en' => '16:00', 'score' => 0],
                    ],
                    'correct' => 'C',
                ],
                [
                    'prompt_id' => 'Saat terjadi kesalahpahaman jadwal dengan rekan kerja yang berbeda bahasa, langkah paling efektif adalah:',
                    'prompt_en' => 'When a scheduling misunderstanding occurs with a colleague speaking another language, the most effective first step is:',
                    'options' => [
                        ['key' => 'A', 'text_id' => 'Membiarkannya dan mengikuti jadwal sendiri', 'text_en' => 'Ignore it and follow your own schedule', 'score' => 0],
                        ['key' => 'B', 'text_id' => 'Mengonfirmasi ulang secara tertulis/visual dengan sopan', 'text_en' => 'Re-confirm politely in writing or visually', 'score' => 1],
                        ['key' => 'C', 'text_id' => 'Langsung mengeluh ke media sosial', 'text_en' => 'Complain directly on social media', 'score' => 0],
                        ['key' => 'D', 'text_id' => 'Meninggalkan lokasi kerja tanpa izin', 'text_en' => 'Leave the workplace without permission', 'score' => 0],
                    ],
                    'correct' => 'B',
                ],
                [
                    'prompt_id' => 'Manakah pasangan kata yang memiliki hubungan serupa dengan "Dokter : Rumah Sakit"?',
                    'prompt_en' => 'Which pair shares the same relationship as "Doctor : Hospital"?',
                    'options' => [
                        ['key' => 'A', 'text_id' => 'Buku : Meja', 'text_en' => 'Book : Table', 'score' => 0],
                        ['key' => 'B', 'text_id' => 'Guru : Sekolah', 'text_en' => 'Teacher : School', 'score' => 1],
                        ['key' => 'C', 'text_id' => 'Sepatu : Jalan', 'text_en' => 'Shoe : Road', 'score' => 0],
                        ['key' => 'D', 'text_id' => 'Hujan : Payung', 'text_en' => 'Rain : Umbrella', 'score' => 0],
                    ],
                    'correct' => 'B',
                ],
            ];

            foreach ($cogItems as $idx => $item) {
                Question::create([
                    'test_section_id' => $cog->id,
                    'type' => QuestionType::MULTIPLE_CHOICE,
                    'prompt_id' => $item['prompt_id'],
                    'prompt_en' => $item['prompt_en'],
                    'options_json' => $item['options'],
                    'correct_answer' => $item['correct'],
                    'score_weight' => 1.0,
                    'sort_order' => $idx + 1,
                    'is_active' => true,
                ]);
            }
        }

        if ($emotion->allQuestions()->count() === 0) {
            $likertOptions = [
                ['key' => '1', 'text_id' => 'Sangat Tidak Setuju', 'text_en' => 'Strongly Disagree', 'score' => 1],
                ['key' => '2', 'text_id' => 'Tidak Setuju', 'text_en' => 'Disagree', 'score' => 2],
                ['key' => '3', 'text_id' => 'Netral', 'text_en' => 'Neutral', 'score' => 3],
                ['key' => '4', 'text_id' => 'Setuju', 'text_en' => 'Agree', 'score' => 4],
                ['key' => '5', 'text_id' => 'Sangat Setuju', 'text_en' => 'Strongly Agree', 'score' => 5],
            ];

            $emoItems = [
                ['id' => 'Saya tetap dapat berpikir tenang ketika menghadapi tekanan atau tenggat waktu yang ketat.', 'en' => 'I can remain calm and think clearly under tight deadlines or pressure.', 'rev' => false],
                ['id' => 'Saya mudah merasa panik ketika ada perubahan mendadak pada jadwal saya.', 'en' => 'I easily feel panicked when sudden changes happen to my schedule.', 'rev' => true],
                ['id' => 'Ketika rindu keluarga di rumah, saya tetap mampu fokus menyelesaikan tanggung jawab utama saya.', 'en' => 'Even when missing family back home, I stay focused on my core responsibilities.', 'rev' => false],
                ['id' => 'Saya dapat menerima masukan atau kritik secara terbuka untuk memperbaiki kinerja saya.', 'en' => 'I can accept constructive feedback openly to improve my performance.', 'rev' => false],
                ['id' => 'Saya memiliki cara yang sehat (seperti istirahat cukup atau beribadah) untuk meredakan stres.', 'en' => 'I practice healthy routines (such as adequate rest or reflection) to manage stress.', 'rev' => false],
            ];

            foreach ($emoItems as $idx => $item) {
                Question::create([
                    'test_section_id' => $emotion->id,
                    'type' => QuestionType::LIKERT,
                    'prompt_id' => $item['id'],
                    'prompt_en' => $item['en'],
                    'options_json' => $likertOptions,
                    'is_reverse_scored' => $item['rev'],
                    'score_weight' => 1.0,
                    'sort_order' => $idx + 1,
                    'is_active' => true,
                ]);
            }
        }

        if ($adapt->allQuestions()->count() === 0) {
            $likertOptions = [
                ['key' => '1', 'text_id' => 'Sangat Tidak Setuju', 'text_en' => 'Strongly Disagree', 'score' => 1],
                ['key' => '2', 'text_id' => 'Tidak Setuju', 'text_en' => 'Disagree', 'score' => 2],
                ['key' => '3', 'text_id' => 'Netral', 'text_en' => 'Neutral', 'score' => 3],
                ['key' => '4', 'text_id' => 'Setuju', 'text_en' => 'Agree', 'score' => 4],
                ['key' => '5', 'text_id' => 'Sangat Setuju', 'text_en' => 'Strongly Agree', 'score' => 5],
            ];

            $adaptItems = [
                ['id' => 'Saya menghormati aturan kerja dan kebiasaan budaya setempat meskipun berbeda dengan kebiasaan asal saya.', 'en' => 'I respect local work rules and cultural norms even when they differ from my home background.', 'rev' => false],
                ['id' => 'Saya bersedia meminta klarifikasi kepada atasan atau pembimbing jika belum memahami instruksi.', 'en' => 'I am willing to ask my supervisor or advisor for clarification whenever instructions are unclear.', 'rev' => false],
                ['id' => 'Saya merasa tidak masalah melanggar prosedur keselamatan selama pekerjaan selesai lebih cepat.', 'en' => 'I do not mind skipping safety procedures as long as the task finishes faster.', 'rev' => true],
                ['id' => 'Saya mampu bekerja sama secara harmonis dengan orang dari berbagai latar belakang budaya.', 'en' => 'I can collaborate harmoniously with people from diverse cultural backgrounds.', 'rev' => false],
                ['id' => 'Saya selalu menjaga kejujuran dalam laporan pekerjaan, kehadiran, maupun keuangan.', 'en' => 'I consistently maintain honesty in work reports, attendance, and financial matters.', 'rev' => false],
            ];

            foreach ($adaptItems as $idx => $item) {
                Question::create([
                    'test_section_id' => $adapt->id,
                    'type' => QuestionType::LIKERT,
                    'prompt_id' => $item['id'],
                    'prompt_en' => $item['en'],
                    'options_json' => $likertOptions,
                    'is_reverse_scored' => $item['rev'],
                    'score_weight' => 1.0,
                    'sort_order' => $idx + 1,
                    'is_active' => true,
                ]);
            }
        }
    }

    private function seedNorms(TestSection $section, string $dimId, string $dimEn): void
    {
        if ($section->norms()->count() > 0) {
            return;
        }

        $norms = [
            [
                'label_id' => 'Sangat Baik',
                'label_en' => 'Excellent',
                'min' => 60,
                'max' => 100,
                'code' => 'very_high',
                'tpl_id' => "Menunjukkan kapasitas {$dimId} yang sangat kuat dan konsisten untuk menghadapi tuntutan lingkungan internasional.",
                'tpl_en' => "Demonstrates very strong and consistent {$dimEn} well-suited for international environments.",
            ],
            [
                'label_id' => 'Baik / Memenuhi',
                'label_en' => 'Good / Satisfactory',
                'min' => 45,
                'max' => 59.99,
                'code' => 'average',
                'tpl_id' => "Menunjukkan kapasitas {$dimId} yang memadai dan sesuai standar kesiapan keberangkatan.",
                'tpl_en' => "Demonstrates adequate {$dimEn} meeting standard readiness expectations.",
            ],
            [
                'label_id' => 'Perlu Perhatian',
                'label_en' => 'Needs Attention',
                'min' => 0,
                'max' => 44.99,
                'code' => 'risk',
                'tpl_id' => "Aspek {$dimId} memerlukan pendampingan, pembekalan lanjutan, atau evaluasi mendalam oleh psikolog.",
                'tpl_en' => "{$dimEn} requires further coaching, preparation, or in-depth evaluation by a licensed psychologist.",
            ],
        ];

        foreach ($norms as $n) {
            ScoringNorm::create([
                'test_section_id' => $section->id,
                'label_id' => $n['label_id'],
                'label_en' => $n['label_en'],
                'min_standard_score' => $n['min'],
                'max_standard_score' => $n['max'],
                'category_code' => $n['code'],
                'interpretation_template_id' => $n['tpl_id'],
                'interpretation_template_en' => $n['tpl_en'],
            ]);
        }
    }
}
