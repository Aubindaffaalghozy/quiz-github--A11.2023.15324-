<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Data Dokter</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        h2 { margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 6px; text-align: left; }
        th { background-color: #f1f5f9; }
    </style>
</head>
<body>
    <h2>Laporan Data Dokter</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Dokter</th>
                <th>Poli</th>
                <th>Email</th>
                <th>No. KTP</th>
                <th>No. HP</th>
                <th>Alamat</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dokters as $i => $dokter)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $dokter->nama }}</td>
                    <td>{{ optional($dokter->poli)->nama_poli ?? '-' }}</td>
                    <td>{{ $dokter->email }}</td>
                    <td>{{ $dokter->no_ktp }}</td>
                    <td>{{ $dokter->no_hp }}</td>
                    <td>{{ $dokter->alamat }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>