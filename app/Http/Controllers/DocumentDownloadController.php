<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\Document;
use App\Models\Order;
use App\Models\Participant;
use App\Models\ProctoringSnapshot;
use App\Services\AuditService;
use App\Services\StorageService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DocumentDownloadController extends Controller
{
    public function __construct(
        private readonly StorageService $storage,
        private readonly AuditService $audit,
    ) {}

    public function downloadDocument(Request $request, Document $document): Response
    {
        $user = $request->user();
        $participant = $document->participant;

        $authorized = match ($user->role) {
            UserRole::SUPER_ADMIN, UserRole::ADMIN, UserRole::PSYCHOLOGIST => true,
            UserRole::PARTNER => $user->partner_id !== null && $participant->partner_id === $user->partner_id,
            UserRole::PARTICIPANT => $participant->user_id === $user->id,
            default => false,
        };

        abort_unless($authorized, 403, 'Akses ditolak ke dokumen peserta lain.');

        if (! $this->storage->exists($document->pdf_path)) {
            abort(404, 'File dokumen tidak ditemukan di penyimpanan.');
        }

        $document->increment('download_count');
        $this->audit->log('document.downloaded', $document, "Dokumen {$document->document_number} diunduh oleh {$user->email}.");

        $downloadName = str_replace('/', '-', $document->document_number).'.pdf';

        return $this->storage->download($document->pdf_path, $downloadName, [
            'Content-Type' => 'application/pdf',
        ]);
    }

    public function downloadInvoice(Request $request, Order $order): Response
    {
        $user = $request->user();
        $authorized = match ($user->role) {
            UserRole::SUPER_ADMIN, UserRole::ADMIN, UserRole::FINANCE => true,
            UserRole::PARTNER => $user->partner_id !== null && $order->partner_id === $user->partner_id,
            UserRole::PARTICIPANT => $order->participant->user_id === $user->id,
            default => false,
        };

        abort_unless($authorized, 403);

        $order->loadMissing(['participant.user', 'package', 'partner']);

        $pdf = Pdf::loadView('pdf.invoice', [
            'order' => $order,
            'institution' => config('psikonusa.institution'),
        ])->setPaper('a4', 'portrait');

        $filename = ($order->invoice_number ?: $order->order_code).'.pdf';

        return $pdf->download($filename);
    }

    public function viewIdentityFile(Request $request, Participant $participant, string $type): Response
    {
        $user = $request->user();
        $authorized = in_array($user->role, [UserRole::SUPER_ADMIN, UserRole::ADMIN, UserRole::PSYCHOLOGIST], true)
            || $participant->user_id === $user->id;

        abort_unless($authorized, 403);

        $path = match ($type) {
            'ktp' => $participant->ktp_photo_path,
            'selfie' => $participant->selfie_photo_path,
            default => null,
        };

        abort_unless($path && $this->storage->exists($path), 404);

        $this->audit->log('participant.identity_viewed', $participant, "Akses berkas identitas ({$type}) oleh {$user->email}.");

        return response($this->storage->get($path), 200, [
            'Content-Type' => 'image/jpeg',
            'Cache-Control' => 'private, max-age=60',
        ]);
    }

    public function viewSnapshot(Request $request, ProctoringSnapshot $snapshot): Response
    {
        $user = $request->user();
        abort_unless(in_array($user->role, [UserRole::SUPER_ADMIN, UserRole::ADMIN, UserRole::PSYCHOLOGIST], true), 403);
        abort_unless($this->storage->exists($snapshot->image_path), 404);

        return response($this->storage->get($snapshot->image_path), 200, [
            'Content-Type' => 'image/jpeg',
            'Cache-Control' => 'private, max-age=60',
        ]);
    }
}
