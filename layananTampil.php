<head>
    <link rel="stylesheet" href="style.css">
</head>

<center>
    <h2>DATA LAYANAN DESA SONEYAN</h2>
    <a href="?halaman=layananTambah" class="btn btn-sm">Tambah Layanan</a>
</center>

<div class="card-container layanan-list">
    <?php
    $sql_tampil = "SELECT * FROM tb_layanan";
    $query_tampil = mysqli_query($konek, $sql_tampil);
    while ($data = mysqli_fetch_array($query_tampil, MYSQLI_BOTH)) {
    ?>
        <div class="card card-layanan">
            <h3><?php echo $data['jenisLayanan']; ?></h3>
            <p><strong>ID:</strong> <?php echo $data['idLayanan']; ?></p>
            <p><?php echo $data['deskripsi']; ?></p>
            <div class="card-actions">
                <a href="?halaman=layananUbah&kode=<?php echo $data['idLayanan']; ?>" class="btn btn-warning btn-sm">Ubah</a>
                <a href="?halaman=layananAksi&kode=<?php echo $data['idLayanan']; ?>" onclick="return confirm('Apakah anda yakin hapus data ini?')" class="btn btn-danger btn-sm">Hapus</a>
            </div>
        </div>
    <?php } ?>
</div>


