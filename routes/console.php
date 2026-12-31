<?php

use App\Enums\UserRole;
use App\Jobs\SendExamReminderJob;
use App\Models\TestPackage;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schedule;

// Pengingat otomatis peserta yang belum menyelesaikan tes (FR-64)
Schedule::job(new SendExamReminderJob())->hourly();

// Runs on every deploy. It only fills what is missing, so edits made in the admin panel survive.
Artisan::command('app:bootstrap', function () {
    if (! TestPackage::query()->exists()) {
        DB::transaction(fn () => $this->call('db:seed', ['--class' => DatabaseSeeder::class, '--force' => true]));
    }

    if (User::withTrashed()->where('role', UserRole::SUPER_ADMIN)->exists()) {
        return;
    }

    $email = strtolower((string) getenv('ADMIN_EMAIL'));
    $password = (string) getenv('ADMIN_PASSWORD');

    if (! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 12) {
        $this->warn('No super admin yet: set ADMIN_EMAIL and ADMIN_PASSWORD (12+ characters), then redeploy.');

        return;
    }

    User::create([
        'name' => 'Super Admin',
        'email' => $email,
        'whatsapp' => (string) getenv('ADMIN_WHATSAPP') ?: '620000000000',
        'role' => UserRole::SUPER_ADMIN,
        'password' => $password,
        'email_verified_at' => now(),
        'is_active' => true,
    ]);
    $this->info('Super admin created.');
})->purpose('Seed the test catalog and the first super admin if they are missing');
