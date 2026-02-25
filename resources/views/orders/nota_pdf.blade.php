<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Nota {{ $order->order_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1f2937; }
        .header { margin-bottom: 20px; }
        .title { font-size: 18px; font-weight: bold; margin-bottom: 4px; }
        .subtitle { color: #4b5563; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        td { border: 1px solid #d1d5db; padding: 8px; vertical-align: top; }
        .label { width: 35%; background: #f8fafc; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">NOTA / TANDA JADI</div>
        <div class="subtitle">Klienix - Internal CS</div>
    </div>

    <table>
        <tr><td class="label">Nomor Order</td><td>{{ $order->order_number }}</td></tr>
        <tr><td class="label">Tanggal Order</td><td>{{ $order->order_date->format('d-m-Y') }}</td></tr>
        <tr><td class="label">Nama Klien</td><td>{{ $order->client_name }}</td></tr>
        <tr><td class="label">Kontak WA</td><td>{{ $order->contact_whatsapp }}</td></tr>
        <tr><td class="label">Judul Aplikasi</td><td>{{ $order->app_title }}</td></tr>
        <tr><td class="label">Paket</td><td>{{ $order->package->name }}</td></tr>
        <tr><td class="label">Harga Paket</td><td>Rp {{ number_format((float) $order->package_price, 0, ',', '.') }}</td></tr>
        <tr><td class="label">Penyesuaian Spesifikasi</td><td>Rp {{ number_format((float) $order->spec_adjustment_fee, 0, ',', '.') }}</td></tr>
        <tr><td class="label">Add-on Fitur Kompleks</td><td>Rp {{ number_format((float) $order->feature_addon_fee, 0, ',', '.') }}</td></tr>
        <tr><td class="label">Biaya Setup Server</td><td>Rp {{ number_format((float) $order->server_setup_fee, 0, ',', '.') }}</td></tr>
        <tr><td class="label">Total Pembayaran</td><td>Rp {{ number_format((float) $order->total_payment, 0, ',', '.') }}</td></tr>
        <tr><td class="label">DP</td><td>Rp {{ number_format((float) $order->down_payment, 0, ',', '.') }}</td></tr>
        <tr><td class="label">Estimasi Selesai</td><td>{{ optional($order->estimated_finish_date)->format('d-m-Y') ?? '-' }}</td></tr>
        <tr><td class="label">Deadline Klien</td><td>{{ $order->deadline->format('d-m-Y') }}</td></tr>
        <tr><td class="label">Database</td><td>{{ strtoupper($order->database_type ?? '-') }}</td></tr>
        <tr><td class="label">Framework</td><td>{{ $order->framework_preference ? ucwords(str_replace('-', ' ', $order->framework_preference)) : '-' }}</td></tr>
        <tr><td class="label">Deploy</td><td>{{ $order->deployment_type ? ucwords(str_replace('-', ' ', $order->deployment_type)) : '-' }}</td></tr>
        <tr><td class="label">Hosting</td><td>{{ $order->hosting_package ? ucwords(str_replace('-', ' ', $order->hosting_package)) : '-' }}</td></tr>
    </table>
</body>
</html>
