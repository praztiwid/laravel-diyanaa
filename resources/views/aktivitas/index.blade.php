<body>
    @include('layouts.header')     
<div class="container mt-5 mb-5">
    <h2 class="mb-4">Daftar Aktivitas</h2>
    <a href="{{ route('aktivitas.create') }}" class="btn btn-primary mb-3">
        + Tambah Aktivitas
    </a>
    <table class="table table-bordered"> 
    <thead>
        <tr>
            <th>Nama Aktivitas</th>
            <th>Deskripsi</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $item)
        <tr>
            <td>{{ $item->nama_aktivitas }}</td>
            <td>{{ $item->deskripsi }}</td>
            <td>{{ date('d-m-Y', strtotime($item->tanggal)) }}</td>
            <td>{{ $item->status ? 'Selesai' : 'Belum Selesai' }}</td>
            <td>
                <a href="{{ route('aktivitas.show', $item->id) }}" class="btn btn-info btn-sm">Lihat</a>
                <a href="{{ route('aktivitas.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('aktivitas.destroy', $item->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus aktivitas ini?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
    @include('layouts.footer')
    
    
</body>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aktivitas</title>
    <style>
        /* Gaya dasar */
        body {
            font-family: 'Poppins', Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f9fd;
            color: #222;
        }

        /* Header dengan gradasi */
        header {
            background: linear-gradient(to right, #4ab3e2, #9b87c9, #e979ac);
            color: white;
            padding: 20px 0;
        }

        /* Kontainer header */
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 90%;
            margin: 0 auto;
        }

        /* Judul di header */
        .header-container h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
            font-style: italic;
        }

        /* Navigasi */
        nav a {
            color: white;
            text-decoration: none;
            margin: 0 15px;
            font-weight: 500;
            transition: opacity 0.2s;
        }

        nav a:hover {
            opacity: 0.7;
        }

        /* Konten utama */
        .content {
            text-align: center;
            padding: 40px 20px;
        }

        .content h2 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 25px;
        }

        /* Tabel aktivitas */
        table {
            margin: 0 auto;
            border-collapse: collapse;
            width: 85%;
            background-color: white;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            border-radius: 6px;
            overflow: hidden;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }

        /* Warna abu-abu lembut pada header tabel */
        th {
            background-color: #eaeaea;
            color: #000;
            font-weight: 600;
        }

        /* Warna baris bergantian */
        tr:nth-child(even) {
            background-color: #f5f5f5;
        }

        tr:hover {
            background-color: #f0f0f0;
        }
