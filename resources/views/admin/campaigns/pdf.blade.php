<!DOCTYPE html>
<html>
<head>
    <title>Laporan Campaign Iklan</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2>Laporan Data Campaign Iklan</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Produk</th>
                <th>Platform</th>
                <th>Durasi</th>
                <th>Biaya</th>
            </tr>
        </thead>
        <tbody>
            @foreach($campaigns as $c)
            <tr>
                <td>{{ $c->id_campaign }}</td>
                <td>{{ $c->nama_produk }}</td>
                <td>{{ $c->platform }}</td>
                <td>{{ $c->durasi }}</td>
                <td>Rp {{ number_format($c->biaya, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>