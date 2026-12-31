<?php

use App\Http\Controllers\AuthActionController;
use App\Http\Controllers\DocumentDownloadController;
use App\Http\Controllers\ExamProctorApiController;
use App\Http\Controllers\ExportController;
use App\Livewire\Admin\AuditLogIndex;
use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\Admin\PackageManager;
use App\Livewire\Admin\ParticipantManager;
use App\Livewire\Admin\PaymentManager;
use App\Livewire\Admin\UserRoleManager;
use App\Livewire\Auth\LoginPage;
use App\Livewire\Auth\OtpVerifyPage;
use App\Livewire\Auth\RegisterPage;
use App\Livewire\Auth\TwoFactorChallengePage;
use App\Livewire\Auth\TwoFactorSetupPage;
use App\Livewire\Participant\CheckoutPage;
use App\Livewire\Participant\Dashboard as ParticipantDashboard;
use App\Livewire\Participant\ExamRoom;
use App\Livewire\Participant\IdentityCheckPage;
use App\Livewire\Participant\OrderDetailPage;
use App\Livewire\Participant\ProfilePage;
use App\Livewire\Partner\Dashboard as PartnerDashboard;
use App\Livewire\Psychologist\Dashboard as PsychologistDashboard;
use App\Livewire\Psychologist\LiveProctorMonitor;
use App\Livewire\Psychologist\ResultReviewPage;
use App\Livewire\Public\CatalogPage;
use App\Livewire\Public\HelpPage;
use App\Livewire\Public\HomePage;
use App\Livewire\Public\VerifyDocumentPage;
use Illuminate\Support\Facades\Route;

// Public pages
Route::get('/', HomePage::class)->name('home');
Route::get('/paket', CatalogPage::class)->name('catalog');
Route::get('/verifikasi', VerifyDocumentPage::class)->middleware('throttle:verify-doc')->name('documents.verify');
Route::get('/bantuan', HelpPage::class)->name('help');
Route::get('/locale/{locale}', [AuthActionController::class, 'switchLocale'])->name('locale.switch');

// Guest Auth pages
Route::middleware('guest')->group(function () {
    Route::get('/daftar', RegisterPage::class)->name('register');
    Route::get('/masuk', LoginPage::class)->name('login');
});

// Authenticated common routes
Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthActionController::class, 'logout'])->name('logout');
    Route::get('/verifikasi-otp', OtpVerifyPage::class)->name('otp.verify');
    Route::get('/2fa/challenge', TwoFactorChallengePage::class)->name('two-factor.challenge');
    Route::get('/2fa/setup', TwoFactorSetupPage::class)->name('two-factor.setup');

    // Secure file downloads (authorized in controller)
    Route::get('/dokumen/{document}/unduh', [DocumentDownloadController::class, 'downloadDocument'])->name('documents.download');
    Route::get('/invoice/{order}/unduh', [DocumentDownloadController::class, 'downloadInvoice'])->name('orders.invoice');
    Route::get('/identitas/{participant}/{type}', [DocumentDownloadController::class, 'viewIdentityFile'])->name('identity.view');
    Route::get('/proctor/snapshot/{snapshot}', [DocumentDownloadController::class, 'viewSnapshot'])->name('proctor.snapshot');

    // Proctoring AJAX endpoints (authenticated participant owning session)
    Route::post('/exam/{uuid}/snapshot', [ExamProctorApiController::class, 'snapshot'])->name('exam.snapshot');
    Route::post('/exam/{uuid}/violation', [ExamProctorApiController::class, 'violation'])->name('exam.violation');
    Route::post('/exam/{uuid}/heartbeat', [ExamProctorApiController::class, 'heartbeat'])->name('exam.heartbeat');
});

// Participant area
Route::middleware(['auth', 'role:participant', 'otp.verified'])->prefix('peserta')->name('participant.')->group(function () {
    Route::get('/dashboard', ParticipantDashboard::class)->name('dashboard');
    Route::get('/profil', ProfilePage::class)->name('profile');
    Route::get('/checkout/{package:slug}', CheckoutPage::class)->name('checkout');
    Route::get('/pesanan/{orderCode}', OrderDetailPage::class)->name('orders.show');
    Route::get('/ujian/{uuid}/identitas', IdentityCheckPage::class)->name('exam.identity');
    Route::get('/ujian/{uuid}/mulai', ExamRoom::class)->name('exam.room');
});

// Psychologist area (NFR-09 2FA ready)
Route::middleware(['auth', 'role:psychologist,super_admin', '2fa', 'audit'])->prefix('psikolog')->name('psychologist.')->group(function () {
    Route::get('/dashboard', PsychologistDashboard::class)->name('dashboard');
    Route::get('/tinjauan/{result}', ResultReviewPage::class)->name('results.review');
    Route::get('/proctor-live', LiveProctorMonitor::class)->name('proctor.live');
});

// Partner P3MI / Agency area
Route::middleware(['auth', 'role:partner,super_admin'])->prefix('mitra')->name('partner.')->group(function () {
    Route::get('/dashboard', PartnerDashboard::class)->name('dashboard');
    Route::get('/template-import', [ExportController::class, 'partnerTemplate'])->name('template.download');
});

// Admin & Finance area
Route::middleware(['auth', 'role:admin,super_admin,finance', '2fa', 'audit'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', AdminDashboard::class)->name('dashboard');
    Route::get('/pembayaran', PaymentManager::class)->name('payments');
    Route::get('/peserta', ParticipantManager::class)->middleware('role:admin,super_admin')->name('participants');
    Route::get('/peserta/export', [ExportController::class, 'participants'])->middleware('role:admin,super_admin')->name('participants.export');
    Route::get('/paket', PackageManager::class)->middleware('role:admin,super_admin')->name('packages');
    Route::get('/audit-log', AuditLogIndex::class)->middleware('role:admin,super_admin')->name('audit-logs');
    Route::get('/pengguna', UserRoleManager::class)->middleware('role:super_admin')->name('users');
});
