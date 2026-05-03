<head>
    <link rel="stylesheet" href="style.css">
</head>

<?php
// Mengambil data dari tb_layanan berdasarkan idLayanan dari URL
if (isset($_GET['kode'])) {
    $sql_cek = "SELECT * FROM tb_layanan WHERE idLayanan='" . $_GET['kode'] . "'";
    $query_cek = mysqli_query($konek, $sql_cek);
    $data_cek = mysqli_fetch_array($query_cek, MYSQLI_BOTH);
}
?>

<form action="?halaman=layananAksi" method="post" enctype="multipart/form-data">
    <center>
        <h2>UBAH DATA JENIS LAYANAN</h2>
    </center>

    <div class="form-group">
        <label>ID LAYANAN:</label>
        <input type="text" name="txtIdLayanan" value="<?php echo $data_cek['idLayanan']; ?>" maxlength="5" readonly required>
    </div>

    <div class="form-group">
        <label>JENIS LAYANAN:</label>
        <input type="text" class="form-control" name="txtJenisLayanan" value="<?php echo $data_cek['jenisLayanan']; ?>" required>
    </div>

    <div class="form-group">
        <label>DESKRIPSI:</label>
        <input type="text" class="form-control" name="txtDeskripsi" value="<?php echo $data_cek['deskripsi']; ?>" required>
    </div>

   <div class="form-group">
        <button type="submit" class="btn btn-warning btn-sm"
            name="btnUBAH">UBAH</button>
        <a href="?halaman=layananTampil" class='btn btn-dark btnsm'>BATAL</a>
    </div>
</form>
