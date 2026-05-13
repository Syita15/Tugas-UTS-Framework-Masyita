<style>
    /* Background Biru Gelap */
    body {
        font-family: 'Segoe UI', sans-serif;
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        color: #f8fafc;
        margin: 0;
        padding: 40px;
        display: flex;
        flex-direction: column;
        align-items: center;
        min-height: 100vh;
    }

    h1 {
        color: #38bdf8;
        text-shadow: 0 0 10px rgba(56, 189, 248, 0.3);
    }

    /* Tombol Tambah Data */
    .btn-add {
        background: linear-gradient(135deg, #0ea5e9 0%, #2563eb 100%);
        color: white;
        padding: 10px 20px;
        text-decoration: none;
        border-radius: 8px;
        font-weight: bold;
        margin-bottom: 20px;
        display: inline-block;
    }

    /* Tabel Aesthetic */
    table {
        width: 100%;
        max-width: 800px;
        border-collapse: collapse;
        background: rgba(30, 41, 59, 0.7);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
    }

    th {
        background-color: #1e293b;
        color: #38bdf8;
        padding: 15px;
        text-align: left;
    }

    td {
        padding: 15px;
        border-bottom: 1px solid #334155;
        color: #cbd5e1;
    }
</style>

<h1>Daftar Mahasiswa</h1>
<a href="{{ route('mahasiswa.create') }}">Tambah Data</a>

<table border="1">
    <tr>
        <th>NIM</th>
        <th>Nama</th>
        <th>Jurusan</th>
    </tr>
    @foreach ($mahasiswas as $mhs)
    <tr>
        <td>{{ $mhs->nim }}</td>
        <td>{{ $mhs->nama }}</td>
        <td>
            <form action="{{ route('mahasiswa.destroy', $mhs->id) }}" method="POST">
                @csrf @method('DELETE')
                <button type="submit">Sistem Komputer</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>