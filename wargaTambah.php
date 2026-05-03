<head>
    <link rel="stylesheet" href="style.css">
</head>

<form action="?halaman=wargaAksi" method="post" enctype="multipart/form-data">
    <center>
        <h2>TAMBAH DATA WARGA</h2>
    </center>

    <div class="form-group">
        <label>NIK:</label>
        <input type="text" class="form-control" name="txtNik" placeholder="Masukkan NIK"
            pattern="[0-9]{16}" maxlength="16" required
            title="NIK harus terdiri dari 16 digit angka">

    </div>

    <div class="form-group">
        <label>NAMA:</label>
        <input type="text" class="form-control" placeholder="Masukkan Nama" name="txtNama" required>
    </div>

    <div class="form-group">
        <label>TEMPAT LAHIR:</label>
        <input type="text" class="form-control" placeholder="Masukkan Tempat Lahir" name="txtTempatLahir" required>
    </div>

    <div class="form-group">
        <label>TANGGAL LAHIR:</label>
        <input type="date" class="form-control" name="txtTanggalLahir" required>
    </div>

    <div class="form-group">
        <label>JENIS KELAMIN:</label><br>
        <input type="radio" name="txtJekel" value="Laki-laki" required> Laki-laki
        <input type="radio" name="txtJekel" value="Perempuan" required> Perempuan
    </div>

    <div class="form-group">
        <label>ALAMAT:</label>
        <input type="text" class="form-control" placeholder="Masukkan Alamat" name="txtAlamat" required>
    </div>

    <div class="form-group">
        <label>AGAMA:</label>
        <select class="form-control" name="txtAgama" required>
            <option value="">-- Pilih Agama --</option>
            <option value="Islam">Islam</option>
            <option value="Kristen">Kristen</option>
            <option value="Katolik">Katolik</option>
            <option value="Hindu">Hindu</option>
            <option value="Buddha">Buddha</option>
            <option value="Konghucu">Konghucu</option>
        </select>
    </div>

    <div class="form-group">
        <button type="submit" class="btn btn-success btn-sm" name="btnSIMPAN">SIMPAN</button>
        <a href="?halaman=wargaTampil" class="btn btn-dark btn-sm">BATAL</a>
    </div>
</form>