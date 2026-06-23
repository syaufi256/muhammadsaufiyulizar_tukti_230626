<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laporan Resmi Rekapitulasi Anggota UKM POLIBAN</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 30px; text-align: center; }
        .header { margin-bottom: 30px; border-bottom: 3px double #000; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 10px; text-align: left; font-size: 13px; }
        th { bg-color: #f2f2f2; }
    </style>
</head>
<body onload="window.print()">

    <div class="header">
        <h2>UNIT KEGIATAN MAHASISWA (UKM) POLIBAN</h2>
        <p>REKAPITULASI LAPORAN DATA ANGGOTA RESMI TERDAFTAR</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>Nama Mahasiswa</th>
                <th>Program Studi</th>
                <th>Nama Organisasi UKM</th>
                <th>Tanggal Terdaftar</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $row)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $row->mahasiswa->nim }}</td>
                <td>{{ $row->mahasiswa->nama }}</td>
                <td>{{ $row->mahasiswa->prodi }}</td>
                <td>{{ $row->ukm->nama_ukm }}</td>
                <td>{{ \Carbon\Carbon::parse($row->tanggal_daftar)->format('d-m-Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>