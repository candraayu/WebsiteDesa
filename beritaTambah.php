<head>
    <link rel="stylesheet" href="style.css">
</head>

<form action="?halaman=beritaAksi" method="post" enctype="multipart/form-data">
    <center>
        <h2>TAMBAH BERITA DESA SONEYAN</h2>
    </center>

    <div class="form-group">
        <label>ID BERITA:</label>
        <input type="text" class="form-control" name="txtIdBerita" value="BA" maxlength="5" pattern="BA\d{3}" 
            title="ID harus diawali BA dan diikuti 3 digit angka (contoh: BA001)" required>
    </div>

    <div class="form-group">
        <label>JUDUL:</label>
        <input type="text" class="form-control" placeholder="Masukkan Judul" name="txtJudul" required>
    </div>

    <div class="form-group">
        <label>ISI BERITA:</label>
        <input type="text" class="form-control" placeholder="Masukkan Isi Berita" name="txtIsi" required>
    </div>

    <div class="form-group">
        <label>TANGGAL BERITA:</label>
        <input type="date" class="form-control" name="txtTanggalBerita" required>
    </div>

    <div class="form-group">
        <label>GAMBAR:</label>
        <input type="file" class="form-control" name="txtGambar" accept="image/*" required>
    </div>

    <div class="form-group">
        <button type="submit" class="btn btn-success btn-sm" name="btnSIMPAN">SIMPAN</button>
        <a href="?halaman=beritaTampil" class="btn btn-dark btn-sm">BATAL</a>
    </div>
</form>
