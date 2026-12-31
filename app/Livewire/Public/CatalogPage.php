<?php

namespace App\Livewire\Public;

use App\Models\TestPackage;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.public')]
class CatalogPage extends Component
{
    public string $category = '';
    public string $currency = 'IDR';

    public function mount(): void
    {
        $cat = (string) request()->query('category', '');
        if (in_array($cat, ['cpmi', 'student', 'professional'], true)) {
            $this->category = $cat;
        }
    }

    public function render()
    {
        $packages = TestPackage::where('is_active', true)
            ->when($this->category !== '', fn ($q) => $q->where('target_category', $this->category))
            ->orderBy('sort_order')
            ->get();

        return view('livewire.public.catalog-page', [
            'packages' => $packages,
            'currencies' => config('psikonusa.currencies'),
        ]);
    }
}
