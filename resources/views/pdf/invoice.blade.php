<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $order->invoice_number ?: $order->order_code }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; padding: 24px; }
        .header { display: table; width: 100%; border-bottom: 2px solid #0f766e; padding-bottom: 12px; margin-bottom: 18px; }
        .left, .right { display: table-cell; vertical-align: top; }
        .right { text-align: right; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; }
        th { background: #f1f5f9; }
        .badge { display: inline-block; padding: 4px 10px; background: #ccfbf1; color: #115e59; font-weight: bold; font-size: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="left">
            <h2 style="margin: 0; color: #0f766e;">{{ $institution['name'] }}</h2>
            <p style="margin: 3px 0; font-size: 9px;">{{ $institution['address'] }}</p>
            <p style="margin: 0; font-size: 9px;">{{ $institution['email'] }} • {{ $institution['phone'] }}</p>
        </div>
        <div class="right">
            <h1 style="margin: 0; font-size: 18px;">INVOICE</h1>
            <div style="font-size: 10px; margin-top: 4px;">{{ $order->invoice_number ?: $order->order_code }}</div>
            <div class="badge" style="margin-top: 6px;">{{ strtoupper($order->status->label()) }}</div>
        </div>
    </div>

    <p><strong>Ditagihkan kepada:</strong><br>
        {{ $order->participant->full_name_ktp }}<br>
        {{ $order->participant->user->email }} • {{ $order->participant->user->whatsapp }}<br>
        @if ($order->partner)
            Mitra: {{ $order->partner->organization_name }}
        @endif
    </p>

    <table>
        <thead>
            <tr>
                <th>Deskripsi Layanan</th>
                <th style="width: 22%;">Kode Order</th>
                <th style="width: 22%; text-align: right;">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $order->package->name_id }}<br><span style="font-size: 9px; color: #64748b;">{{ $order->package->name_en }}</span></td>
                <td>{{ $order->order_code }}</td>
                <td style="text-align: right;"><strong>{{ $order->formatted_amount }}</strong></td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: right;"><strong>Total Pembayaran</strong></td>
                <td style="text-align: right;"><strong>{{ $order->formatted_amount }}</strong></td>
            </tr>
        </tbody>
    </table>

    <p style="margin-top: 20px; font-size: 9.5px; color: #64748b;">
        Tanggal Order: {{ $order->created_at->format('d F Y H:i') }} WIB<br>
        @if ($order->paid_at)
            Tanggal Lunas: {{ $order->paid_at->format('d F Y H:i') }} WIB ({{ $order->payment_method }})
        @endif
    </p>
</body>
</html>
