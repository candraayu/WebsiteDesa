<head>
    <link rel="stylesheet" href="style.css">
</head>

<form action="?halaman=pemohonAksi" method="post" enctype="multipart/form-data">
    <center>
        <h2>TAMBAH DATA PENGAJUAN SURAT PERMOHONAN</h2>
    </center>

    <div class="form-group">
        <label>ID PEMOHON:</label>
        <input type="text" class="form-control" name="txtIdPemohon" value="PH" maxlength="5" pattern="PH\d{3}"
            title="ID harus diawali PH dan diikuti 3 digit angka (contoh: PH001)" required>
    </div>

    <div class="form-group">
        <label>NAMA:</label>
        <input type="text" class="form-control" placeholder="Masukkan Nama" name="txtNamaPemohon" required>
    </div>

    <div class="form-group">
        <label>JENIS SURAT:</label>
        <input type="text" class="form-control" placeholder="Masukkan Jenis Surat" name="txtJenisSurat" required>
    </div>

    <div class="form-group">
        <label>KEPERLUAN:</label>
        <input type="text" class="form-control" placeholder="Masukkan Keperluan" name="txtKeperluan" required>
    </div>

    <div class="form-group">
        <label>STATUS SURAT:</label>
        <select class="form-control" name="txtStatus" required>
            <option value="">-- Pilih Status Surat --</option>
            <option value="Pengajuan">Pengajuan</option>
            <option value="Proses">Proses</option>
            <option value="Selesai">Selesai</option>
        </select>
    </div>
    <div class="form-group">
        <button type="submit" class="btn btn-success btn-sm" name="btnSIMPAN">SIMPAN</button>
        <?php
        if ($_SESSION['ses_status'] == "chandra") {
            echo '<a href="?halaman=pemohonTampilUser" class="btn btn-dark btn-sm">BATAL</a>';
        } else {
            echo '<a href="?halaman=pemohonTampil" class="btn btn-dark btn-sm">BATAL</a>';
        }
        ?>
    </div>

</form>