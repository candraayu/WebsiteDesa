<?php
$konek = mysqli_connect("localhost", "root", "", "db_sideson");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1,shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>LAPORAN DATA PENGAJUAN SURAT PERMOHONAN</title>
    <!-- Bootstrap core CSS -->
    <link rel="stylesheet" href="style.css">

</head>

<body>
    <center>
        <br>
        <h2>LAPORAN DATA PENGAJUAN SURAT PERMOHONAN</h2>
        <br>
        <table border="1px">
            <thead>
                <tr>
                    <th>NO</th>
                    <th>ID PEMOHON</th>
                    <th>NAMA</th>
                    <th>JENIS SURAT</th>
                    <th>KEPERLUAN</th>
                    <th>STATUS SURAT</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql_tampil = "SELECT * FROM tb_surat";
                $query_tampil = mysqli_query($konek, $sql_tampil);
                $no = 1;
                while ($data = mysqli_fetch_array($query_tampil, MYSQLI_BOTH)) {
                ?>
                    <tr>
                        <td><?php echo $no; ?></td>
                        <td><?php echo $data['idPemohon']; ?></td>
                        <td><?php echo $data['namaPemohon']; ?></td>
                        <td><?php echo $data['jenisSurat']; ?></td>
                        <td><?php echo $data['keperluan']; ?></td>
                        <td><?php echo $data['statusSurat']; ?></td>
                    </tr>
                <?php
                    $no++;
                }
                ?>
            </tbody>
        </table>
    </center>
    <br>
    <div class="ttd">
        <b>Pati, <?php echo date("d-m-Y"); ?></b>
        <br><br><br><br>
        <u>Kepala Desa Soneyan</u>
    </div>

    <script>
        //perintah untuk cetak di browser
        window.print();
    </script>
</body>

</html>