<?php

namespace App\Livewire\Public;

use App\Models\Document;
use App\Models\DocumentVerificationLog;
use App\Repositories\Contracts\DocumentRepositoryInterface;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.public')]
class VerifyDocumentPage extends Component
{
    public string $query = '';
    public bool $searched = false;
    public ?Document $document = null;

    public function mount(): void
    {
        $code = (string) request()->query('code', '');
        if ($code !== '') {
            $this->query = $code;
            $this->verify(app(DocumentRepositoryInterface::class));
        }
    }

    public function verify(DocumentRepositoryInterface $documents): void
    {
        $this->validate([
            'query' => 'required|string|min:4|max:64',
        ], [
            'query.required' => 'Masukkan nomor dokumen atau kode verifikasi QR.',
        ]);

        $this->searched = true;
        $this->document = $documents->findByCodeOrNumber($this->query);

        DocumentVerificationLog::create([
            'document_id' => $this->document?->id,
            'queried_code' => strtoupper(trim($this->query)),
            'is_valid' => $this->document?->status?->isValid() ?? false,
            'ip_address' => request()->ip(),
            'user_agent' => substr((string) request()->userAgent(), 0, 255),
            'verified_at' => now(),
        ]);
    }

    public function render()
    {
        return view('livewire.public.verify-document-page');
    }
}
