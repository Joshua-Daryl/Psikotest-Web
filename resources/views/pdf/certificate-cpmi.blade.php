<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Surat Keterangan Psikologi - {{ $documentNumber }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; line-height: 1.5; margin: 0; padding: 18px 26px; }
        .header { border-bottom: 3px double #0f766e; padding-bottom: 10px; margin-bottom: 16px; }
        .header h1 { margin: 0; font-size: 16px; color: #0f172a; text-transform: uppercase; letter-spacing: 0.5px; }
        .header p { margin: 2px 0 0; font-size: 9px; color: #475569; }
        .title-box { text-align: center; margin: 16px 0; }
        .title-box h2 { margin: 0; font-size: 14px; text-decoration: underline; text-transform: uppercase; color: #0f766e; }
        .title-box .doc-no { font-size: 10px; margin-top: 4px; font-weight: bold; }
        table.meta { width: 100%; border-collapse: collapse; margin: 10px 0 14px; }
        table.meta td { padding: 4px 6px; vertical-align: top; }
        table.scores { width: 100%; border-collapse: collapse; margin: 12px 0; font-size: 10px; }
        table.scores th, table.scores td { border: 1px solid #cbd5e1; padding: 6px 8px; }
        table.scores th { background: #f1f5f9; text-align: left; }
        .box { border: 1px solid #cbd5e1; background: #f8fafc; padding: 10px 12px; margin: 12px 0; border-radius: 4px; }
        .recommendation { border: 2px solid #0f766e; background: #f0fdfa; padding: 10px 12px; margin: 14px 0; text-align: center; font-weight: bold; font-size: 12px; color: #115e59; }
        .footer-grid { width: 100%; margin-top: 22px; border-collapse: collapse; }
        .footer-grid td { vertical-align: bottom; }
        .sig-space { height: 55px; }
        .verify-note { font-size: 8.5px; color: #64748b; border-top: 1px solid #e2e8f0; margin-top: 18px; padding-top: 6px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $institution['name'] }}</h1>
        <p>{{ $institution['license'] }}</p>
        <p>{{ $institution['address'] }} • Telp: {{ $institution['phone'] }} • Email: {{ $institution['email'] }}</p>
    </div>

    <div class="title-box">
        <h2>SURAT KETERANGAN HASIL PEMERIKSAAN PSIKOLOGI</h2>
        <div class="doc-no">Nomor: {{ $documentNumber }}</div>
    </div>

    <p>Yang bertanda tangan di bawah ini, Psikolog penanggung jawab pada <strong>{{ $institution['name'] }}</strong>, menerangkan bahwa telah dilaksanakan pemeriksaan psikologi secara daring terawasi terhadap:</p>

    <table class="meta">
        <tr>
            <td style="width: 30%;">Nama Lengkap (sesuai KTP)</td>
            <td style="width: 2%;">:</td>
            <td><strong>{{ $participant->full_name_ktp }}</strong></td>
        </tr>
        <tr>
            <td>NIK / No. Paspor</td>
            <td>:</td>
            <td>{{ $participant->masked_nik }} {{ $participant->masked_passport ? '/ ' . $participant->masked_passport : '' }}</td>
        </tr>
        <tr>
            <td>Tanggal Lahir / Jenis Kelamin</td>
            <td>:</td>
            <td>{{ $participant->date_of_birth?->format('d F Y') }} / {{ $participant->gender === 'P' ? 'Perempuan' : 'Laki-laki' }}</td>
        </tr>
        <tr>
            <td>Kategori / Program</td>
            <td>:</td>
            <td>{{ $participant->category->label() }} — {{ $participant->program_type }}</td>
        </tr>
        <tr>
            <td>Negara Tujuan</td>
            <td>:</td>
            <td>{{ $participant->destination_country }}</td>
        </tr>
        <tr>
            <td>Tanggal Pemeriksaan</td>
            <td>:</td>
            <td>{{ $session->started_at?->format('d F Y H:i') }} WIB</td>
        </tr>
    </table>

    <table class="scores">
        <thead>
            <tr>
                <th>Aspek Psikologis yang Dinilai</th>
                <th style="width: 16%; text-align: center;">Skor Mentah</th>
                <th style="width: 14%; text-align: center;">T-Score</th>
                <th style="width: 22%;">Kategori</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($result->standard_scores ?? [] as $dimKey => $std)
                @php $raw = $result->raw_scores[$dimKey] ?? ['raw' => 0, 'max' => 0]; @endphp
                <tr>
                    <td>{{ $std['title_id'] }}</td>
                    <td style="text-align: center;">{{ $raw['raw'] }} / {{ $raw['max'] }}</td>
                    <td style="text-align: center;"><strong>{{ $std['t_score'] }}</strong></td>
                    <td>{{ $std['label_id'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="box">
        <strong>Ringkasan & Interpretasi Psikolog:</strong><br>
        {!! nl2br(e($result->interpretation_id ?: $result->auto_summary_id)) !!}
        @if ($result->recommendation_notes_id)
            <br><br><strong>Catatan Pengembangan:</strong><br>
            {!! nl2br(e($result->recommendation_notes_id)) !!}
        @endif
    </div>

    <div class="recommendation">
        KESIMPULAN: {{ strtoupper($result->recommendationLabel('id')) }}
    </div>

    <table class="footer-grid">
        <tr>
            <td style="width: 55%;">
                @if ($qrSvgBase64)
                    <img src="{{ $qrSvgBase64 }}" style="width: 92px; height: 92px;" alt="QR Verifikasi">
                @endif
                <div style="font-size: 9px; color: #334155; margin-top: 4px;">
                    Kode Verifikasi: <strong>{{ $verificationCode }}</strong><br>
                    Pindai QR atau kunjungi:<br>
                    <span style="color: #0f766e;">{{ $verifyUrl }}</span>
                </div>
            </td>
            <td style="width: 45%; text-align: center;">
                Jakarta, {{ $issuedAt->format('d F Y') }}<br>
                Psikolog Penanggung Jawab,
                <div class="sig-space"></div>
                <strong><u>{{ $profile?->full_title_name ?? $signer->name }}</u></strong><br>
                <span style="font-size: 9.5px;">SIPP: {{ $profile?->sipp_number ?? '-' }}</span><br>
                @if ($profile?->str_number)
                    <span style="font-size: 9px;">STR: {{ $profile->str_number }}</span>
                @endif
            </td>
        </tr>
    </table>

    <div class="verify-note">
        Dokumen ini ditandatangani secara elektronik dan berlaku sampai dengan {{ $validUntil->format('d F Y') }}. Keaslian dokumen dapat diperiksa publik menggunakan nomor dokumen atau QR code di atas.
    </div>
</body>
</html>
