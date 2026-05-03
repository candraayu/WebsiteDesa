<head>
    <link rel="stylesheet" href="style.css">
</head>

<form action="?halaman=layananAksi" method="post" enctype="multipart/form-data">
    <center>
        <h2>TAMBAH DATA JENIS LAYANAN</h2>
    </center>

    <div class="form-group">
        <label>ID LAYANAN:</label>
        <input type="text" class="form-control" name="txtIdLayanan" value="LN" maxlength="5" pattern="LN\d{3}" 
            title="ID harus diawali LN dan diikuti 3 digit angka (contoh: LN001)" required>
    </div>

    <div class="form-group">
        <label>JENIS LAYANAN:</label>
        <input type="text" class="form-control" placeholder="Masukkan Jenis Layanan" name="txtJenisLayanan" required>
    </div>

    <div class="form-group">
        <label>DESKRIPSI:</label>
        <input type="text" class="form-control" placeholder="Masukkan Deskripsi" name="txtDeskripsi" required>
    </div>

    <div class="form-group">
        <button type="submit" class="btn btn-success btn-sm" name="btnSIMPAN">SIMPAN</button>
        <a href="?halaman=layananTampil" class="btn btn-dark btn-sm">BATAL</a>
    </div>
</form>
