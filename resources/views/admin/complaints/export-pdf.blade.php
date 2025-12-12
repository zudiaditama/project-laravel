<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Pengaduan</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 11px; color: #333; line-height: 1.4; }
        .no-print { display: block; margin-bottom: 20px; padding: 10px; background: #f0f9ff; border: 1px solid #0284c7; border-radius: 4px; text-align: center; }
        .no-print button { padding: 8px 16px; background: #0284c7; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 12px; }
        .no-print button:hover { background: #0369a1; }
        .container { padding: 20px; }
        .header { margin-bottom: 30px; border-bottom: 3px solid #1e3a8a; padding-bottom: 15px; }
        .header-top { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px; }
        .header-left h1 { font-size: 24px; color: #1e3a8a; margin-bottom: 5px; }
        .header-left p { font-size: 10px; color: #666; }
        .header-right { text-align: right; font-size: 10px; color: #666; }
        .summary { margin: 20px 0; display: flex; gap: 20px; }
        .summary-item { flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 4px; background: #f9f9f9; }
        .summary-item strong { color: #1e3a8a; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        thead { background: #1e3a8a; color: white; }
        th { padding: 12px; text-align: left; font-weight: 600; border: 1px solid #1e3a8a; }
        td { padding: 10px; border: 1px solid #ddd; }
        tbody tr:nth-child(odd) { background: #f9f9f9; }
        tbody tr:nth-child(even) { background: #fff; }
        .status-pending { color: #ca8a04; font-weight: 600; }
        .status-processing { color: #0284c7; font-weight: 600; }
        .status-resolved { color: #16a34a; font-weight: 600; }
        .status-rejected { color: #dc2626; font-weight: 600; }
        .footer { margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd; font-size: 9px; color: #999; text-align: center; }
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()">🖨️ Cetak / Simpan sebagai PDF</button>
        <p style="font-size: 10px; margin-top: 5px; color: #0284c7;">Atau gunakan Ctrl+P untuk print dialog</p>
    </div>

    <div class="container">
        <div class="header">
            <div class="header-top">
                <div class="header-left">
                    <h1>Laporan Pengaduan</h1>
                    <p>Sistem Pengaduan Masyarakat - Tanggal Cetak: {{ now()->setTimezone(config('app.timezone'))->format('d M Y H:i') }}</p>
                </div>
                <div class="header-right">
                    <p><strong>Total Laporan:</strong> {{ $complaints->count() }}</p>
                </div>
            </div>
        </div>

        @php
            $pending = $complaints->where('status', 'pending')->count();
            $processing = $complaints->where('status', 'processing')->count();
            $resolved = $complaints->where('status', 'resolved')->count();
            $rejected = $complaints->where('status', 'rejected')->count();
        @endphp
        <div class="summary">
            <div class="summary-item">
                <strong>Menunggu:</strong><br/>{{ $pending }}
            </div>
            <div class="summary-item">
                <strong>Diproses:</strong><br/>{{ $processing }}
            </div>
            <div class="summary-item">
                <strong>Selesai:</strong><br/>{{ $resolved }}
            </div>
            <div class="summary-item">
                <strong>Ditolak:</strong><br/>{{ $rejected }}
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width: 5%">#</th>
                    <th style="width: 20%">Judul</th>
                    <th style="width: 20%">Pengirim</th>
                    <th style="width: 12%">Kategori</th>
                    <th style="width: 12%">Status</th>
                    <th style="width: 13%">Dibuat</th>
                    <th style="width: 13%">Selesai</th>
                </tr>
            </thead>
            <tbody>
                @foreach($complaints as $c)
                    <tr>
                        <td>#{{ str_pad($c->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td><strong>{{ Str::limit($c->title, 40) }}</strong></td>
                        <td>{{ $c->user->name ?? 'N/A' }}</td>
                        <td>{{ $c->category->name ?? '-' }}</td>
                        <td>
                            <span class="status-{{ $c->status }}">
                                {{ $c->getStatusLabelAttribute() }}
                            </span>
                        </td>
                        <td>{{ $c->created_at ? $c->created_at->setTimezone(config('app.timezone'))->format('d M Y') : '-' }}</td>
                        <td>{{ $c->resolved_at ? $c->resolved_at->setTimezone(config('app.timezone'))->format('d M Y') : '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="footer">
            <p>Laporan ini dibuat secara otomatis dari Sistem Pengaduan Masyarakat. Untuk informasi lebih lanjut, hubungi administrator.</p>
        </div>
    </div>
</body>
</html>
