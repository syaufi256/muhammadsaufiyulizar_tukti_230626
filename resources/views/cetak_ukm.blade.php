<!DOCTYPE html>
<html>
<head>
    <title>Cetak Data Master Unit UKM</title>
    <style>body { font-family: Arial, sans-serif; text-align: center; padding: 30px; } table { width: 100%; border-collapse: collapse; margin-top: 20px; } th, td { border: 1px solid #000; padding: 10px; text-align: left; }</style>
</head>
<body onload="window.print()">
    <h2>DATA MASTER UNIT KEGIATAN MAHASISWA (UKM)</h2>
    <hr>
    <table>
        <thead><tr><th>No</th><th>Nama Unit Organisasi UKM</th><th>Deskripsi Keterangan</th></tr></thead>
        <tbody>
            @foreach($data as $i => $r)
            <tr><td>{{ $i+1 }}</td><td>{{ $r->nama_ukm }}</td><td>{{ $r->deskripsi ?? 'Tidak ada keterangan' }}</td></tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>