<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Berita</title>
</head>
<body>
    <h1>Tambah Data Berita</h1>
    <form action="{{ route('berita.store') }}" method="POST">
        @csrf
        <div>
            <label>Judul Berita</label>
            <input type="text" name="judul_berita" value="{{ old('judul_berita') }}">
            @error('judul_berita')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label>Isi Berita</label>
            <textarea name="isi_berita" rows="5" cols="40">{{ old('isi_berita') }}</textarea>
            @error('isi_berita')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label>Kategori Berita</label>
            <select name="kategori_berita">
                <option value="">-- Pilih Kategori --</option>
                <option value="Teknologi">Teknologi</option>
                <option value="Pendidikan">Pendidikan</option>
                <option value="Olahraga">Olahraga</option>
                <option value="Ekonomi">Ekonomi</option>
                <option value="Umum">Umum</option>
            </select>
            @error('kategori_berita')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>
        <button type="submit">Simpan</button>
        <a href="{{ route('berita.index') }}">Kembali</a>
    </form>
</body>
</html>