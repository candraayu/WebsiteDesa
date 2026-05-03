<head>
    <link rel="stylesheet" href="style.css">
</head>

<?php
// Mengambil data dari tb_surat berdasarkan idPemohon dari URL
if (isset($_GET['kode'])) {
    $sql_cek = "SELECT * FROM tb_surat WHERE idPemohon='" . $_GET['kode'] . "'";
    $query_cek = mysqli_query($konek, $sql_cek);
    $data_cek = mysqli_fetch_array($query_cek, MYSQLI_BOTH);
}
?>

<form action="?halaman=pemohonAksi" method="post" enctype="multipart/form-data">
    <center>
        <h2>UBAH DATA PENGAJUAN SURAT PERMOHONAN</h2>
    </center>

    <div class="form-group">
        <label>ID PEMOHON:</label>
        <input type="text" name="txtIdPemohon" value="<?php echo $data_cek['idPemohon']; ?>" maxlength="5" readonly required>
    </div>

    <div class="form-group">
        <label>NAMA:</label>
        <input type="text" class="form-control" name="txtNamaPemohon" value="<?php echo $data_cek['namaPemohon']; ?>" required>
    </div>

    <div class="form-group">
        <label>JENIS SURAT:</label>
        <input type="text" class="form-control" name="txtJenisSurat" value="<?php echo $data_cek['jenisSurat']; ?>" required>
    </div>

    <div class="form-group">
        <label>KEPERLUAN:</label>
        <input type="text" class="form-control" name="txtKeperluan" value="<?php echo $data_cek['keperluan']; ?>" required>
    </div>

    <div class="form-group">
        <label>STATUS SURAT:</label>
        <select class="form-control" name="txtStatus" required>
            <option value="">-- Pilih Status Surat --</option>
            <option value="Pengajuan" <?php if ($data_cek['statusSurat'] == 'Pengajuan') echo 'selected'; ?>>Pengajuan</option>
            <option value="Proses" <?php if ($data_cek['statusSurat'] == 'Proses') echo 'selected'; ?>>Proses</option>
            <option value="Selesai" <?php if ($data_cek['statusSurat'] == 'Selesai') echo 'selected'; ?>>Selesai</option>
        </select>
    </div>

   <div class="form-group">
        <button type="submit" class="btn btn-warning btn-sm"
            name="btnUBAH">UBAH</button>
        <a href="?halaman=pemohonTampil" class='btn btn-dark btnsm'>BATAL</a>
    </div>
</form>
