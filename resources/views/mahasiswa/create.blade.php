<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mahasiswa</title>
</head>
<body>
    <h1>Tambah Mahasiswa</h1>
    <form action="{{ route('mahasiswa.store') }}" method="POST">
        @csrf
        Nama: <input type="text" name="nama"><br>
        NIM: <input type="text" name="nim"><br>
        Jurusan: <input type="text" name="jurusan"><br>
        Alamat: <textarea name="alamat"></textarea><br>
        <button type="submit">Simpan</button>
    </form>
</body>
</html>
