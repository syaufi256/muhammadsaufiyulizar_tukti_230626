<!DOCTYPE html>
<html>
<head>
    <title>Cetak Data Master Mahasiswa</title>
    <style>body { font-family: Arial, sans-serif; text-align: center; padding: 30px; } table { width: 100%; border-collapse: collapse; margin-top: 20px; } th, td { border: 1px solid #000; padding: 10px; text-align: left; }</style>
</head>
<body onload="window.print()">
    <h2>DATA MASTER MAHASISWA POLIBAN</h2>
    <hr>
    <table>
        <thead><tr><th>No</th><th>NIM</th><th>Nama</th><th>Prodi</th><th>Email</th></tr></thead>
        <tbody>
            @foreach($data as $i => $r)
            <tr><td>{{ $i+1 }}</td><td>{{ $r->nim }}</td><td>{{ $r->nama }}</td><td>{{ $r->prodi }}</td><td>{{ $r->email }}</td></tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>