<?php

namespace Database\Seeders;

use App\Enums\ParticipantCategory;
use App\Enums\UserRole;
use App\Models\Participant;
use App\Models\Partner;
use App\Models\PsychologistProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserAndPartnerSeeder extends Seeder
{
    public function run(): void
    {
        $partner = Partner::updateOrCreate(
            ['code' => 'P3MI-NKM-001'],
            [
                'organization_name' => 'PT Nusantara Karya Mandiri (P3MI)',
                'license_number' => 'SIP3MI No. 112/KP2MI/2025',
                'contact_person' => 'Budi Santoso',
                'email' => 'mitra@nkm-p3mi.id',
                'whatsapp' => '6281211112222',
                'address' => 'Jl. Letjen MT Haryono Kav. 10, Jakarta Timur',
                'quota_total' => 250,
                'quota_used' => 0,
                'allow_credit_term' => true,
                'payment_term_days' => 14,
                'credit_limit' => 50000000,
                'outstanding_balance' => 0,
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'superadmin@psikonusa.id'],
            [
                'name' => 'Super Admin PsikoNusa',
                'whatsapp' => '6281200000001',
                'role' => UserRole::SUPER_ADMIN,
                'password' => Hash::make('Admin#Psiko2026!'),
                'email_verified_at' => now(),
                'whatsapp_verified_at' => now(),
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@psikonusa.id'],
            [
                'name' => 'Siti Rahmawati',
                'whatsapp' => '6281200000002',
                'role' => UserRole::ADMIN,
                'password' => Hash::make('Admin#Psiko2026!'),
                'email_verified_at' => now(),
                'whatsapp_verified_at' => now(),
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'finance@psikonusa.id'],
            [
                'name' => 'Dewi Lestari',
                'whatsapp' => '6281200000003',
                'role' => UserRole::FINANCE,
                'password' => Hash::make('Finance#Psiko2026!'),
                'email_verified_at' => now(),
                'whatsapp_verified_at' => now(),
                'is_active' => true,
            ]
        );

        $psy1 = User::updateOrCreate(
            ['email' => 'psikolog1@psikonusa.id'],
            [
                'name' => 'Dr. Ratna Wijaya, M.Psi., Psikolog',
                'whatsapp' => '6281200000004',
                'role' => UserRole::PSYCHOLOGIST,
                'password' => Hash::make('Psikolog#2026!'),
                'email_verified_at' => now(),
                'whatsapp_verified_at' => now(),
                'is_active' => true,
            ]
        );

        PsychologistProfile::updateOrCreate(
            ['user_id' => $psy1->id],
            [
                'full_title_name' => 'Dr. Ratna Wijaya, M.Psi., Psikolog',
                'sipp_number' => '20250412-2019-02-1184',
                'str_number' => 'STR-PSI-00118492',
                'himpsi_member_id' => 'HIMPSI-JKT-0412',
                'specialization' => 'Psikologi Industri, Organisasi & Penempatan Migran',
                'license_valid_until' => now()->addYears(3)->toDateString(),
                'is_available' => true,
                'max_daily_reviews' => 35,
            ]
        );

        $psy2 = User::updateOrCreate(
            ['email' => 'psikolog2@psikonusa.id'],
            [
                'name' => 'Andi Pratama, M.Psi., Psikolog',
                'whatsapp' => '6281200000005',
                'role' => UserRole::PSYCHOLOGIST,
                'password' => Hash::make('Psikolog#2026!'),
                'email_verified_at' => now(),
                'whatsapp_verified_at' => now(),
                'is_active' => true,
            ]
        );

        PsychologistProfile::updateOrCreate(
            ['user_id' => $psy2->id],
            [
                'full_title_name' => 'Andi Pratama, M.Psi., Psikolog',
                'sipp_number' => '20250891-2020-02-2271',
                'str_number' => 'STR-PSI-00227104',
                'himpsi_member_id' => 'HIMPSI-BDG-0891',
                'specialization' => 'Asesmen Pendidikan Internasional & Karir Global',
                'license_valid_until' => now()->addYears(2)->toDateString(),
                'is_available' => true,
                'max_daily_reviews' => 30,
            ]
        );

        User::updateOrCreate(
            ['email' => 'mitra@nkm-p3mi.id'],
            [
                'name' => 'Budi Santoso (Mitra P3MI)',
                'whatsapp' => '6281211112222',
                'role' => UserRole::PARTNER,
                'partner_id' => $partner->id,
                'password' => Hash::make('Mitra#Psiko2026!'),
                'email_verified_at' => now(),
                'whatsapp_verified_at' => now(),
                'is_active' => true,
            ]
        );

        $demoCpmi = User::updateOrCreate(
            ['email' => 'peserta.cpmi@example.com'],
            [
                'name' => 'Rina Marlina',
                'whatsapp' => '6281300001111',
                'role' => UserRole::PARTICIPANT,
                'partner_id' => $partner->id,
                'password' => Hash::make('Peserta#2026!'),
                'email_verified_at' => now(),
                'whatsapp_verified_at' => now(),
                'is_active' => true,
            ]
        );

        Participant::updateOrCreate(
            ['user_id' => $demoCpmi->id],
            [
                'partner_id' => $partner->id,
                'assigned_psychologist_id' => $psy1->id,
                'nik_encrypted' => '3201015204960001',
                'nik_hash' => hash('sha256', '3201015204960001'),
                'passport_encrypted' => 'C1234567',
                'full_name_ktp' => 'Rina Marlina',
                'date_of_birth' => '1996-04-12',
                'gender' => 'P',
                'last_education' => 'SMA/SMK',
                'category' => ParticipantCategory::CPMI,
                'destination_country' => 'Taiwan',
                'program_type' => 'Pekerja Domestik / Caregiver',
                'domicile_city' => 'Indramayu',
                'pdp_consent_at' => now(),
                'pdp_consent_ip' => '127.0.0.1',
                'pdp_consent_version' => '1.0',
            ]
        );

        $demoStudent = User::updateOrCreate(
            ['email' => 'student@example.com'],
            [
                'name' => 'Dimas Nugroho',
                'whatsapp' => '6281300002222',
                'role' => UserRole::PARTICIPANT,
                'password' => Hash::make('Peserta#2026!'),
                'locale' => 'en',
                'email_verified_at' => now(),
                'whatsapp_verified_at' => now(),
                'is_active' => true,
            ]
        );

        Participant::updateOrCreate(
            ['user_id' => $demoStudent->id],
            [
                'assigned_psychologist_id' => $psy2->id,
                'nik_encrypted' => '3174011809990002',
                'nik_hash' => hash('sha256', '3174011809990002'),
                'passport_encrypted' => 'E9876543',
                'full_name_ktp' => 'Dimas Nugroho',
                'date_of_birth' => '1999-09-18',
                'gender' => 'L',
                'last_education' => 'S1 / Bachelor',
                'category' => ParticipantCategory::STUDENT,
                'destination_country' => 'Jerman',
                'program_type' => 'Master Degree / Scholarship',
                'domicile_city' => 'Jakarta Selatan',
                'pdp_consent_at' => now(),
                'pdp_consent_ip' => '127.0.0.1',
                'pdp_consent_version' => '1.0',
            ]
        );
    }
}
