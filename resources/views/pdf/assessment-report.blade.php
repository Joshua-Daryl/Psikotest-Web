<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Psychological Assessment Report - {{ $documentNumber }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10.5px; color: #1e293b; line-height: 1.5; margin: 0; padding: 18px 26px; }
        .header { border-bottom: 3px solid #0f766e; padding-bottom: 10px; margin-bottom: 14px; }
        .header h1 { margin: 0; font-size: 16px; color: #0f172a; }
        .header p { margin: 2px 0 0; font-size: 8.8px; color: #475569; }
        .banner { background: #0f172a; color: #ffffff; padding: 10px 14px; margin-bottom: 14px; }
        .banner h2 { margin: 0; font-size: 13px; letter-spacing: 0.4px; }
        .banner span { font-size: 9px; color: #5eead4; }
        table.meta { width: 100%; border-collapse: collapse; margin-bottom: 12px; font-size: 10px; }
        table.meta td { padding: 4px 6px; border-bottom: 1px solid #e2e8f0; }
        table.scores { width: 100%; border-collapse: collapse; margin: 12px 0; font-size: 9.8px; }
        table.scores th, table.scores td { border: 1px solid #cbd5e1; padding: 6px 8px; }
        table.scores th { background: #f1f5f9; }
        .section-box { border: 1px solid #cbd5e1; background: #f8fafc; padding: 10px 12px; margin: 10px 0; }
        .section-title { font-weight: bold; color: #0f766e; text-transform: uppercase; font-size: 9.5px; margin-bottom: 4px; }
        .conclusion { border: 2px solid #0f766e; background: #f0fdfa; padding: 10px; text-align: center; font-weight: bold; color: #115e59; margin: 12px 0; }
        .footer-grid { width: 100%; margin-top: 20px; border-collapse: collapse; }
        .footer-grid td { vertical-align: bottom; }
        .sig-space { height: 50px; }
        .note { font-size: 8px; color: #64748b; border-top: 1px solid #e2e8f0; margin-top: 14px; padding-top: 6px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $institution['name'] }}</h1>
        <p>{{ $institution['license'] }} • {{ $institution['address'] }}</p>
        <p>{{ $institution['email'] }} • {{ $institution['phone'] }} • {{ $institution['website'] }}</p>
    </div>

    <div class="banner">
        <h2>PSYCHOLOGICAL ASSESSMENT REPORT</h2>
        <span>Document No: {{ $documentNumber }} • Verification Code: {{ $verificationCode }}</span>
    </div>

    <table class="meta">
        <tr>
            <td style="width: 28%; color: #475569;">Candidate Name / Nama</td>
            <td><strong>{{ $participant->full_name_ktp }}</strong></td>
            <td style="width: 22%; color: #475569;">Assessment Date</td>
            <td>{{ $session->started_at?->format('d M Y') }}</td>
        </tr>
        <tr>
            <td style="color: #475569;">Category / Program</td>
            <td>{{ $participant->category->label('en') }} — {{ $participant->program_type }}</td>
            <td style="color: #475569;">Destination Country</td>
            <td>{{ $participant->destination_country }}</td>
        </tr>
        <tr>
            <td style="color: #475569;">ID / Passport (Masked)</td>
            <td>{{ $participant->masked_nik }} {{ $participant->masked_passport ? ' / '.$participant->masked_passport : '' }}</td>
            <td style="color: #475569;">Overall T-Score</td>
            <td><strong>{{ number_format($result->overall_score, 2) }}</strong></td>
        </tr>
    </table>

    <table class="scores">
        <thead>
            <tr>
                <th>Psychological Dimension / Dimensi</th>
                <th style="width: 14%; text-align: center;">Raw</th>
                <th style="width: 12%; text-align: center;">T-Score</th>
                <th style="width: 13%; text-align: center;">Percentile</th>
                <th style="width: 22%;">Classification</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($result->standard_scores ?? [] as $dimKey => $std)
                @php $raw = $result->raw_scores[$dimKey] ?? ['raw' => 0, 'max' => 0]; @endphp
                <tr>
                    <td>{{ $std['title_en'] }}<br><span style="color: #64748b; font-size: 8.5px;">{{ $std['title_id'] }}</span></td>
                    <td style="text-align: center;">{{ $raw['raw'] }}/{{ $raw['max'] }}</td>
                    <td style="text-align: center;"><strong>{{ $std['t_score'] }}</strong></td>
                    <td style="text-align: center;">{{ $std['percentile'] }}th</td>
                    <td>{{ $std['label_en'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="section-box">
        <div class="section-title">Psychologist Interpretation (English)</div>
        {!! nl2br(e($result->interpretation_en ?: $result->auto_summary_en)) !!}
        @if ($result->recommendation_notes_en)
            <br><br><strong>Recommendations:</strong><br>{!! nl2br(e($result->recommendation_notes_en)) !!}
        @endif
    </div>

    @if ($language !== 'en')
        <div class="section-box">
            <div class="section-title">Ringkasan Interpretasi (Bahasa Indonesia)</div>
            {!! nl2br(e($result->interpretation_id ?: $result->auto_summary_id)) !!}
            @if ($result->recommendation_notes_id)
                <br><br><strong>Catatan Pengembangan:</strong><br>{!! nl2br(e($result->recommendation_notes_id)) !!}
            @endif
        </div>
    @endif

    <div class="conclusion">
        FINAL RECOMMENDATION: {{ strtoupper($result->recommendationLabel('en')) }}
    </div>

    <table class="footer-grid">
        <tr>
            <td style="width: 55%;">
                @if ($qrSvgBase64)
                    <img src="{{ $qrSvgBase64 }}" style="width: 90px; height: 90px;" alt="QR Verify">
                @endif
                <div style="font-size: 8.8px; color: #334155; margin-top: 3px;">
                    Scan QR or verify online at:<br>
                    <span style="color: #0f766e;">{{ $verifyUrl }}</span>
                </div>
            </td>
            <td style="width: 45%; text-align: center;">
                Jakarta, {{ $issuedAt->format('d F Y') }}<br>
                Licensed Psychologist / Psikolog,
                <div class="sig-space"></div>
                <strong><u>{{ $profile?->full_title_name ?? $signer->name }}</u></strong><br>
                <span style="font-size: 9px;">SIPP: {{ $profile?->sipp_number ?? '-' }}</span>
            </td>
        </tr>
    </table>

    <div class="note">
        This digitally signed psychological report is confidential and valid until {{ $validUntil->format('d F Y') }}. Document authenticity may be independently verified using the QR code above.
    </div>
</body>
</html>
