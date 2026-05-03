<head>
    <link rel="stylesheet" href="style.css">
</head>

<center>
    <h2>DATA WARGA DESA SONEYAN</h2>
    <!--perintah Tambah Data menuju file wargaTambah.php-->
    <a href="?halaman=wargaTambah" class="btn btn-sm">Tambah Data</a>
</center>
<br>
<table class="table table-hover">
    <thead>
        <tr>
            <!--perintah th untuk membuat header tabel-->
            <th>NO</th>
            <th>NIK</th>
            <th>NAMA</th>
            <th>TEMPAT LAHIR</th>
            <th>TANGGAL LAHIR</th>
            <th>JENIS KELAMIN</th>
            <th>ALAMAT</th>
            <th>AGAMA</th>
            <th>AKSI</th>
        </tr>
    </thead>
    <tbody>
        <?php
        //perintah untuk mengambil data dari tb_warga
        $sql_tampil = "SELECT * FROM tb_warga";
        $query_tampil = mysqli_query($konek, $sql_tampil);
        $no = 1; //nilai awal no
        while ($data = mysqli_fetch_array($query_tampil, MYSQLI_BOTH)) {
        ?>
            <tr>
                <!--perintah menampilkan data sesuai nama field jumlah td sesuai dengan jumlah th diatas-->
                <td><?php echo $no; ?></td>
                <td><?php echo $data['nik']; ?></td>
                <td><?php echo $data['nama']; ?></td>
                <td><?php echo $data['tempatLahir']; ?></td>
                <td><?php echo $data['tanggalLahir']; ?></td>
                <td><?php echo $data['jekel']; ?></td>
                <td><?php echo $data['alamat']; ?></td>
                <td><?php echo $data['agama']; ?></td>
                <td>
                    <!--perintah Ubah Data menuju file wargaUbah.php dengan acuan
                    kode yang berisi data nik
                    perintah Hapus Data menuju file wargaHapus.php dengan
                    acuan kode yang berisi data nik-->
                    <a href="?halaman=wargaUbah&kode=<?php echo
                        $data['nik']; ?>" class='btn btn-warning btn-sm'>Ubah</a>
                    <a href="?halaman=wargaAksi&kode=<?php echo
                        $data['nik']; ?>" onclick="return confirm('Apakah anda yakin hapus data ini ?')" class='btn btn-danger btn-sm'>Hapus</a>
                </td>
            </tr>
        <?php
            //auto increment no
            $no++;
        }
        ?>
    </tbody>
</table>