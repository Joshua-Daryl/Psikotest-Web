<?php

namespace App\Livewire\Partner;

use App\Models\Partner;
use App\Models\PartnerInvoice;
use App\Models\TestPackage;
use App\Repositories\Contracts\DocumentRepositoryInterface;
use App\Repositories\Contracts\ParticipantRepositoryInterface;
use App\Services\ExcelService;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class Dashboard extends Component
{
    use WithFileUploads, WithPagination;

    public $importFile;
    public ?int $selectedPackageId = null;
    public bool $useCreditTerm = true;
    public string $search = '';
    public array $importReport = [];

    public function mount(): void
    {
        $first = TestPackage::where('is_active', true)->orderBy('sort_order')->first();
        $this->selectedPackageId = $first?->id;
    }

    public function importParticipants(ExcelService $excel): void
    {
        $partner = $this->resolvePartner();
        abort_unless($partner !== null, 403, 'Akun Anda tidak terhubung ke organisasi mitra.');

        $this->validate([
            'importFile' => 'required|file|mimes:xlsx,csv,txt|max:5120',
            'selectedPackageId' => 'required|exists:test_packages,id',
        ]);

        $package = TestPackage::findOrFail($this->selectedPackageId);
        $ext = $this->importFile->getClientOriginalExtension();

        $this->importReport = $excel->importPartnerParticipants(
            $this->importFile->getRealPath(),
            $ext,
            $partner,
            $package,
            $this->useCreditTerm
        );

        $this->reset('importFile');
    }

    private function resolvePartner(): ?Partner
    {
        $user = auth()->user();
        if ($user->partner_id) {
            return $user->partner;
        }

        // Super admin previewing partner portal
        return $user->role->value === 'super_admin' ? Partner::first() : null;
    }

    public function render(ParticipantRepositoryInterface $participants, DocumentRepositoryInterface $documents)
    {
        $partner = $this->resolvePartner();
        abort_unless($partner !== null, 403, 'Data mitra tidak ditemukan.');

        return view('livewire.partner.dashboard', [
            'partner' => $partner,
            'packages' => TestPackage::where('is_active', true)->orderBy('sort_order')->get(),
            'participants' => $participants->forPartner($partner->id, ['search' => $this->search], 15),
            'documents' => $documents->paginateForPartner($partner->id, 10),
            'invoices' => PartnerInvoice::where('partner_id', $partner->id)->latest()->get(),
        ]);
    }
}
