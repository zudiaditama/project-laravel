<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="application/vnd.ms-excel; charset=UTF-8">
    <title>Laporan Pengaduan - Excel</title>
    <style>
        * { margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; font-size: 11px; color: #333; }
        .no-print { display: block; margin: 20px; padding: 15px; background: #ecfdf5; border: 1px solid #10b981; border-radius: 4px; text-align: center; }
        .no-print button { padding: 10px 20px; background: #10b981; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 13px; font-weight: 600; }
        .no-print button:hover { background: #059669; }
        .no-print p { font-size: 11px; margin-top: 8px; color: #10b981; }
        .header { margin: 20px; }
        h1 { color: #1e3a8a; font-size: 18px; margin-bottom: 5px; }
        .info { font-size: 10px; color: #666; margin-bottom: 20px; }
        table { border-collapse: collapse; margin: 0; width: 100%; }
        thead { background: #1e3a8a; color: white; }
        th { border: 1px solid #1e3a8a; padding: 10px; text-align: left; font-weight: 600; }
        td { border: 1px solid #ddd; padding: 8px; }
        tbody tr:nth-child(odd) { background: #f9f9f9; }
        tbody tr:nth-child(even) { background: #fff; }
        .footer { margin-top: 20px; margin: 20px; font-size: 9px; color: #999; }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="downloadExcel()">📥 Download Excel</button>
        <p>Atau gunakan Ctrl+S untuk menyimpan halaman ini</p>
    </div>

    <div class="header">
        <h1>Laporan Pengaduan Masyarakat</h1>
        <div class="info">
            <p><strong>Tanggal Cetak:</strong> {{ now()->setTimezone(config('app.timezone'))->format('d M Y H:i') }}</p>
            <p><strong>Total Laporan:</strong> {{ $complaints->count() }}</p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 8%">#</th>
                <th style="width: 25%">Judul</th>
                <th style="width: 18%">Pengirim</th>
                <th style="width: 14%">Kategori</th>
                <th style="width: 12%">Status</th>
                <th style="width: 15%">Dibuat</th>
                <th style="width: 15%">Email</th>
            </tr>
        </thead>
        <tbody>
            @foreach($complaints as $c)
                <tr>
                    <td>#{{ str_pad($c->id, 4, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ Str::limit($c->title, 50) }}</td>
                    <td>{{ $c->user->name ?? 'N/A' }}</td>
                    <td>{{ $c->category->name ?? '-' }}</td>
                    <td>{{ $c->getStatusLabelAttribute() }}</td>
                    <td>{{ $c->created_at ? $c->created_at->setTimezone(config('app.timezone'))->format('d M Y H:i') : '-' }}</td>
                    <td>{{ $c->user->email ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Laporan ini dibuat secara otomatis dari Sistem Pengaduan Masyarakat.</p>
    </div>

    <script>
        function downloadExcel() {
            const element = document.documentElement.outerHTML;
            const blob = new Blob([element], { type: 'application/vnd.ms-excel' });
            const url = window.URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = 'laporan-pengaduan-' + new Date().toISOString().split('T')[0] + '.xls';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            window.URL.revokeObjectURL(url);
        }
    </script>
</body>
</html>
