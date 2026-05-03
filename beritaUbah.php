<head>
    <link rel="stylesheet" href="style.css">
</head>

<?php
// Ambil data berita berdasarkan kode (idBerita)
if (isset($_GET['kode'])) {
    $sql_cek = "SELECT * FROM tb_berita WHERE idBerita='" . $_GET['kode'] . "'";
    $query_cek = mysqli_query($konek, $sql_cek);
    $data_cek = mysqli_fetch_array($query_cek, MYSQLI_BOTH);
}
?>

<form action="?halaman=beritaAksi" method="post" enctype="multipart/form-data">
    <center>
        <h2>UBAH BERITA DESA SONEYAN</h2>
    </center>

    <div class="form-group">
        <label>ID BERITA:</label>
        <input type="text" class="form-control" name="txtIdBerita" value="<?php echo $data_cek['idBerita']; ?>" readonly required>
    </div>

    <div class="form-group">
        <label>JUDUL:</label>
        <input type="text" class="form-control" name="txtJudul" value="<?php echo $data_cek['judul']; ?>" required>
    </div>

    <div class="form-group">
        <label>ISI BERITA:</label>
        <input type="text" class="form-control" name="txtIsi" value="<?php echo $data_cek['isi']; ?>" required>
    </div>

    <div class="form-group">
        <label>TANGGAL BERITA:</label>
        <input type="date" class="form-control" name="txtTanggalBerita" value="<?php echo $data_cek['tanggalBerita']; ?>" required>
    </div>

    <div class="form-group">
        <label>GAMBAR SAAT INI:</label><br>
        <img src="gambar_berita/<?php echo $data_cek['gambar']; ?>" width="150" alt="Gambar Berita">
    </div>

    <div class="form-group">
        <label>GANTI Gambar (jika ingin diubah):</label>
        <input type="file" class="form-control" name="txtGambar" accept="image/*">
    </div>

    <div class="form-group">
        <button type="submit" class="btn btn-warning btn-sm" name="btnUBAH">UBAH</button>
        <a href="?halaman=beritaTampil" class="btn btn-dark btn-sm">BATAL</a>
    </div>
</form>
