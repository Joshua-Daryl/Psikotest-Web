<?php

use App\Jobs\SendExamReminderJob;
use Illuminate\Support\Facades\Schedule;

// Pengingat otomatis peserta yang belum menyelesaikan tes (FR-64)
Schedule::job(new SendExamReminderJob())->hourly();
