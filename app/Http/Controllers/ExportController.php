<?php

namespace App\Http\Controllers;

use App\Repositories\Contracts\ParticipantRepositoryInterface;
use App\Services\ExcelService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function __construct(
        private readonly ParticipantRepositoryInterface $participants,
        private readonly ExcelService $excel,
    ) {}

    public function participants(Request $request): StreamedResponse
    {
        $filters = $request->only(['search', 'category', 'destination_country', 'date_from', 'date_to']);
        $format = $request->query('format', 'xlsx') === 'csv' ? 'csv' : 'xlsx';

        $rows = $this->participants->forExport($filters);

        return $this->excel->exportParticipants($rows, $format);
    }

    public function partnerTemplate(): StreamedResponse
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="template-import-peserta-psikonusa.csv"',
        ];

        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['nama_ktp', 'email', 'whatsapp', 'nik_16_digit', 'tanggal_lahir_yyyy_mm_dd', 'negara_tujuan', 'jenis_program', 'nomor_paspor', 'kategori_cpmi_student_professional']);
            fputcsv($out, ['Siti Aminah', 'siti.aminah@example.com', '6281234567899', '3201015204970099', '1997-04-12', 'Taiwan', 'Caregiver / Perawat Lansia', 'C9988776', 'cpmi']);
            fclose($out);
        }, 'template-import-peserta-psikonusa.csv', $headers);
    }
}
