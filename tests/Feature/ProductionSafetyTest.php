<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Livewire\Auth\TwoFactorSetupPage;
use App\Models\TestPackage;
use App\Models\User;
use App\Services\PaymentGatewayService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ProductionSafetyTest extends TestCase
{
    use RefreshDatabase;

    public function test_production_has_no_simulated_payments(): void
    {
        config(['services.payment.midtrans.server_key' => null, 'services.payment.xendit.secret_key' => null]);
        $this->app['env'] = 'production';

        $this->assertFalse(PaymentGatewayService::sandboxAllowed());
        $this->assertSame([], PaymentGatewayService::availableGateways());
    }

    public function test_bootstrap_seeds_catalog_without_demo_accounts(): void
    {
        $this->app['env'] = 'production';
        putenv('ADMIN_EMAIL=owner@example.com');
        putenv('ADMIN_PASSWORD=a-long-test-password');

        $this->artisan('app:bootstrap')->assertSuccessful();
        $this->artisan('app:bootstrap')->assertSuccessful();

        putenv('ADMIN_EMAIL');
        putenv('ADMIN_PASSWORD');

        $this->assertSame(['owner@example.com'], User::pluck('email')->all());
        $this->assertSame(4, TestPackage::count());
    }

    public function test_password_alone_cannot_switch_off_two_factor(): void
    {
        $this->seed();
        $admin = User::where('role', UserRole::ADMIN)->firstOrFail();
        $admin->forceFill(['two_factor_secret' => 'JBSWY3DPEHPK3PXP', 'two_factor_confirmed_at' => now()])->save();

        Livewire::actingAs($admin)->test(TwoFactorSetupPage::class)
            ->assertRedirect(route('two-factor.challenge'))
            ->assertDontSee('JBSWY3DPEHPK3PXP');

        // An action sent after the second factor lapsed is refused too.
        session()->put('two_factor_verified', true);
        $page = Livewire::actingAs($admin)->test(TwoFactorSetupPage::class);
        session()->forget('two_factor_verified');
        $page->call('disable')->assertForbidden();

        $this->assertTrue($admin->fresh()->hasTwoFactorEnabled());
    }
}
