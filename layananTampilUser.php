<head>
    <link rel="stylesheet" href="style.css">
</head>

<center>
    <h2>DATA LAYANAN DESA SONEYAN</h2>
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
        </div>
    <?php } ?>
</div>


