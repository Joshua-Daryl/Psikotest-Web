<?php

namespace App\Livewire\Admin;

use App\Enums\ParticipantCategory;
use App\Models\TestPackage;
use App\Services\AuditService;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class PackageManager extends Component
{
    public ?int $editingId = null;
    public string $code = '';
    public string $name_id = '';
    public string $name_en = '';
    public string $target_category = 'cpmi';
    public string $price_idr = '275000';
    public int $duration_minutes = 45;
    public int $sla_hours = 6;
    public bool $is_bilingual = false;
    public bool $requires_live_proctor = false;
    public bool $is_active = true;
    public string $description_id = '';
    public string $description_en = '';
    public string $message = '';

    public function edit(int $id): void
    {
        $pkg = TestPackage::findOrFail($id);
        $this->editingId = $pkg->id;
        $this->code = $pkg->code;
        $this->name_id = $pkg->name_id;
        $this->name_en = $pkg->name_en;
        $this->target_category = $pkg->target_category->value;
        $this->price_idr = (string) (int) $pkg->price_idr;
        $this->duration_minutes = (int) $pkg->duration_minutes;
        $this->sla_hours = (int) $pkg->sla_hours;
        $this->is_bilingual = (bool) $pkg->is_bilingual;
        $this->requires_live_proctor = (bool) $pkg->requires_live_proctor;
        $this->is_active = (bool) $pkg->is_active;
        $this->description_id = $pkg->description_id;
        $this->description_en = $pkg->description_en;
    }

    public function save(AuditService $audit): void
    {
        $this->validate([
            'code' => 'required|string|max:32',
            'name_id' => 'required|string|max:180',
            'name_en' => 'required|string|max:180',
            'price_idr' => 'required|numeric|min:1000',
            'duration_minutes' => 'required|integer|min:10|max:240',
        ]);

        $data = [
            'code' => strtoupper($this->code),
            'slug' => Str::slug($this->name_id),
            'name_id' => $this->name_id,
            'name_en' => $this->name_en,
            'target_category' => ParticipantCategory::from($this->target_category),
            'price_idr' => (float) $this->price_idr,
            'duration_minutes' => $this->duration_minutes,
            'sla_hours' => $this->sla_hours,
            'is_bilingual' => $this->is_bilingual,
            'requires_live_proctor' => $this->requires_live_proctor,
            'is_active' => $this->is_active,
            'description_id' => $this->description_id ?: $this->name_id,
            'description_en' => $this->description_en ?: $this->name_en,
        ];

        if ($this->editingId) {
            $pkg = TestPackage::findOrFail($this->editingId);
            $pkg->update($data);
            $audit->log('admin.package_updated', $pkg, "Paket {$pkg->code} diperbarui.");
            $this->message = "Paket {$pkg->code} berhasil diperbarui.";
        } else {
            $pkg = TestPackage::create($data + [
                'documents_included_id' => ['Surat Keterangan Psikologi Resmi (PDF)', 'QR Code Verifikasi Keaslian'],
                'documents_included_en' => ['Official Psychological Certificate (PDF)', 'QR Verification Code'],
            ]);
            $audit->log('admin.package_created', $pkg, "Paket {$pkg->code} dibuat.");
            $this->message = "Paket {$pkg->code} berhasil ditambahkan.";
        }

        $this->reset(['editingId', 'code', 'name_id', 'name_en', 'description_id', 'description_en']);
    }

    public function render()
    {
        return view('livewire.admin.package-manager', [
            'packages' => TestPackage::withCount('sections')->orderBy('sort_order')->get(),
        ]);
    }
}
