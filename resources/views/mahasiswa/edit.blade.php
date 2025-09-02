<!DOCTYPE html>
<html>
<head>
    <title>Edit Mahasiswa</title>
</head>
<body>
    <h1>Edit Mahasiswa</h1>
    <form action="{{ route('mahasiswa.update',$mhs->id) }}" method="POST">
        @csrf
        @method('PUT')
        Nama: <input type="text" name="nama" value="{{ $mhs->nama }}"><br>
        NIM: <input type="text" name="nim" value="{{ $mhs->nim }}"><br>
        Jurusan: <input type="text" name="jurusan" value="{{ $mhs->jurusan }}"><br>
        Alamat: <textarea name="alamat">{{ $mhs->alamat }}</textarea><br>
        <button type="submit">Update</button>
    </form>
</body>
</html>
