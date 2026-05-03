<head>
    <link rel="stylesheet" href="style.css">
</head>

<center>
    <h2>BERITA DESA SONEYAN</h2>
    <a href="?halaman=beritaTambah" class="btn btn-sm">Tambah Berita</a>
</center>

<?php
$sql_tampil = "SELECT * FROM tb_berita ORDER BY tanggalBerita DESC";
$query_tampil = mysqli_query($konek, $sql_tampil);
if (!$query_tampil) {
    die("Query Gagal: " . mysqli_error($konek));
}
while ($data = mysqli_fetch_array($query_tampil, MYSQLI_BOTH)) {
?>
    <div class="card card-berita">
    <!-- Gambar di atas -->
    <img class="card-berita-img" src="gambar_berita/<?php echo $data['gambar']; ?>" alt="Gambar Berita">

    <div class="card-berita-content">
        <!-- Judul dan tanggal sejajar -->
        <div class="card-header">
            <h3><?php echo $data['judul']; ?></h3>
            <div class="card-berita-date">
                <?php echo date("d M Y", strtotime($data['tanggalBerita'])); ?>
            </div>
        </div>

        <p><?php echo $data['isi']; ?></p>

        <div class="card-actions">
            <a href="?halaman=beritaUbah&kode=<?php echo $data['idBerita']; ?>" class="btn btn-warning btn-sm">Ubah</a>
            <a href="?halaman=beritaAksi&kode=<?php echo $data['idBerita']; ?>" onclick="return confirm('Apakah anda yakin hapus data ini?')" class="btn btn-danger btn-sm">Hapus</a>
        </div>
    </div>
</div>


<?php } ?>

