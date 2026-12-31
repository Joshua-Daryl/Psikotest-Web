<?php

namespace App\Livewire\Public;

use App\Models\Faq;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.public')]
class HelpPage extends Component
{
    public string $search = '';

    public function render()
    {
        $faqs = Faq::where('is_active', true)
            ->when($this->search !== '', function ($q) {
                $term = '%'.$this->search.'%';
                $q->where('question_id', 'like', $term)
                    ->orWhere('question_en', 'like', $term)
                    ->orWhere('answer_id', 'like', $term);
            })
            ->orderBy('sort_order')
            ->get();

        return view('livewire.public.help-page', [
            'faqs' => $faqs,
            'whatsappNumber' => config('services.whatsapp.support_number'),
        ]);
    }
}
