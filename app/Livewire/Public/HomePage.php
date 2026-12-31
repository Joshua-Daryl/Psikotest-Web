<?php

namespace App\Livewire\Public;

use App\Models\TestPackage;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.public')]
class HomePage extends Component
{
    public string $currency = 'IDR';

    public function render()
    {
        $packages = TestPackage::where('is_active', true)
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->limit(3)
            ->get();

        return view('livewire.public.home-page', [
            'packages' => $packages,
            'currencies' => config('psikonusa.currencies'),
        ]);
    }
}
