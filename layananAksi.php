<?php
if (isset($_POST['btnSIMPAN'])) {
    // Ambil data
    $id = $_POST['txtIdLayanan'];
    $jenis = $_POST['txtJenisLayanan'];
    $deskripsi = $_POST['txtDeskripsi'];

    // Validasi format ID Layanan
    if (!preg_match('/^LN\d{3}$/', $id)) {
        echo "<script>alert('ID Layanan harus diawali LN dan diikuti 3 digit angka, contoh: LN001');</script>";
        echo "<meta http-equiv='refresh' content='0;url=index.php?halaman=layananTambah'>";
        exit();
    }

    // Proses simpan
    $sql_simpan = "INSERT INTO tb_layanan (idLayanan, jenisLayanan, deskripsi) VALUES (
        '$id', '$jenis', '$deskripsi')";

    $query_simpan = mysqli_query($konek, $sql_simpan);

    if ($query_simpan) {
        echo "<script>alert('Simpan Berhasil');</script>";
        echo "<meta http-equiv='refresh' content='0; url=index.php?halaman=layananTampil'>";
    } else {
        echo "<script>alert('Simpan Gagal');</script>";
        echo "<meta http-equiv='refresh' content='0; url=index.php?halaman=layananTampil'>";
    }
} else if (isset($_POST['btnUBAH'])) {
    // proses ubah
    $sql_ubah = "UPDATE tb_layanan SET 
    jenisLayanan = '" . $_POST['txtJenisLayanan'] . "',
    deskripsi = '" . $_POST['txtDeskripsi'] . "' 
    WHERE idLayanan = '" . $_POST['txtIdLayanan'] . "'";

    $query_ubah = mysqli_query($konek, $sql_ubah);

    if ($query_ubah) {
        echo "<script>alert('Ubah Berhasil');</script>";
        echo "<meta http-equiv='refresh' content='0;url=index.php?halaman=layananTampil'>";
    } else {
        echo "<script>alert('Ubah Gagal');</script>";
        echo "<meta http-equiv='refresh' content='0;url=index.php?halaman=layananTampil'>";
    }
} else if (isset($_GET['kode'])) {
    // proses hapus
    $sql_hapus = "DELETE FROM tb_layanan WHERE idLayanan = '" . $_GET['kode'] . "'";
    $query_hapus = mysqli_query($konek, $sql_hapus);

    if ($query_hapus) {
        echo "<script>alert('Hapus Berhasil');</script>";
        echo "<meta http-equiv='refresh' content='0;url=index.php?halaman=layananTampil'>";
    } else {
        echo "<script>alert('Hapus Gagal');</script>";
        echo "<meta http-equiv='refresh' content='0;url=index.php?halaman=layananTampil'>";
    }
}
