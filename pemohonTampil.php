<head>
    <link rel="stylesheet" href="style.css">
</head>

<center>
    <h2>DATA PENGAJUAN SURAT PERMOHONANAN</h2>
    <!--perintah Tambah Data menuju file pemohonTambah.php-->
    <a href="?halaman=pemohonTambah" class="btn btn-sm">Tambah Data</a>
</center>
<br>
<table class="table table-hover">
    <thead>
        <tr>
            <!--perintah th untuk membuat header tabel-->
            <th>NO</th>
            <th>ID PEMOHON</th>
            <th>NAMA</th>
            <th>JENIS SURAT</th>
            <th>KEPERLUAN</th>
            <th>STATUS</th>
            <th>AKSI</th>
        </tr>
    </thead>
    <tbody>
        <?php
        //perintah untuk mengambil data dari tb_surat
        $sql_tampil = "SELECT * FROM tb_surat";
        $query_tampil = mysqli_query($konek, $sql_tampil);
        $no = 1; //nilai awal no
        while ($data = mysqli_fetch_array($query_tampil, MYSQLI_BOTH)) {
        ?>
            <tr>
                <!--perintah menampilkan data sesuai nama field jumlah td sesuai dengan jumlah th diatas-->
                <td><?php echo $no; ?></td>
                <td><?php echo $data['idPemohon']; ?></td>
                <td><?php echo $data['namaPemohon']; ?></td>
                <td><?php echo $data['jenisSurat']; ?></td>
                <td><?php echo $data['keperluan']; ?></td>
                <td><?php echo $data['statusSurat']; ?></td>
                <td>
                    <!--perintah Ubah Data menuju file pemohonUbah.php dengan acuan
                    kode yang berisi data idpemohon
                    perintah Hapus Data menuju file pemohonHapus.php dengan
                    acuan kode yang berisi data idPemohon-->
                    <a href="?halaman=pemohonUbah&kode=<?php echo
                        $data['idPemohon']; ?>" class='btn btn-warning btn-sm'>Ubah</a>
                    <a href="?halaman=pemohonAksi&kode=<?php echo
                        $data['idPemohon']; ?>" onclick="return confirm('Apakah anda yakin hapus data ini ?')" class='btn btn-danger btn-sm'>Hapus</a>
                </td>
            </tr>
        <?php
            //auto increment no
            $no++;
        }
        ?>
    </tbody>
</table>