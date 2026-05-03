<?php
if (isset($_POST['btnSIMPAN'])) {
    $id = $_POST['txtIdBerita'];
    $judul = $_POST['txtJudul'];
    $isi = $_POST['txtIsi'];
    $tanggal = $_POST['txtTanggalBerita'];

    if (!preg_match('/^BA\d{3}$/', $id)) {
        echo "<script>alert('ID Berita harus diawali BA dan diikuti 3 digit angka, contoh: BA001');</script>";
        echo "<meta http-equiv='refresh' content='0;url=index.php?halaman=beritaTambah'>";
        exit();
    }

    $nama_file = $_FILES['txtGambar']['name'];
    $tmp_file = $_FILES['txtGambar']['tmp_name'];
    $folder_upload = "gambar_berita/";

    if (move_uploaded_file($tmp_file, $folder_upload . $nama_file)) {
        $sql_simpan = "INSERT INTO tb_berita (idBerita, judul, isi, tanggalBerita, gambar) VALUES (
            '$id', '$judul', '$isi', '$tanggal', '$nama_file')";
        $query_simpan = mysqli_query($konek, $sql_simpan);

        if ($query_simpan) {
            echo "<script>alert('Simpan Berhasil');</script>";
            echo "<meta http-equiv='refresh' content='0; url=index.php?halaman=beritaTampil'>";
        } else {
            echo "<script>alert('Simpan Gagal: " . mysqli_error($konek) . "');</script>";
        }
    } else {
        echo "<script>alert('Upload Gambar Gagal');</script>";
        echo "<meta http-equiv='refresh' content='0; url=index.php?halaman=beritaTambah'>";
    }
}

else if (isset($_POST['btnUBAH'])) {
    $id = $_POST['txtIdBerita'];
    $judul = $_POST['txtJudul'];
    $isi = $_POST['txtIsi'];
    $tanggal = $_POST['txtTanggalBerita'];

    $nama_file = $_FILES['txtGambar']['name'];
    $tmp_file = $_FILES['txtGambar']['tmp_name'];
    $folder_upload = "gambar_berita/";

    if (!empty($nama_file)) {
        move_uploaded_file($tmp_file, $folder_upload . $nama_file);
        $sql_ubah = "UPDATE tb_berita SET
            judul = '$judul',
            isi = '$isi',
            tanggalBerita = '$tanggal',
            gambar = '$nama_file'
            WHERE idBerita = '$id'";
    } else {
        $sql_ubah = "UPDATE tb_berita SET
            judul = '$judul',
            isi = '$isi',
            tanggalBerita = '$tanggal'
            WHERE idBerita = '$id'";
    }

    $query_ubah = mysqli_query($konek, $sql_ubah);

    if ($query_ubah) {
        echo "<script>alert('Ubah Berhasil');</script>";
        echo "<meta http-equiv='refresh' content='0;url=index.php?halaman=beritaTampil'>";
    } else {
        echo "<script>alert('Ubah Gagal: " . mysqli_error($konek) . "');</script>";
    }
}

else if (isset($_GET['kode'])) {
    $sql_cari = "SELECT gambar FROM tb_berita WHERE idBerita='" . $_GET['kode'] . "'";
    $query_cari = mysqli_query($konek, $sql_cari);
    $data_cari = mysqli_fetch_array($query_cari);
    if ($data_cari && file_exists("gambar_berita/" . $data_cari['gambar'])) {
        unlink("gambar_berita/" . $data_cari['gambar']);
    }

    $sql_hapus = "DELETE FROM tb_berita WHERE idBerita = '" . $_GET['kode'] . "'";
    $query_hapus = mysqli_query($konek, $sql_hapus);

    if ($query_hapus) {
        echo "<script>alert('Hapus Berhasil');</script>";
        echo "<meta http-equiv='refresh' content='0;url=index.php?halaman=beritaTampil'>";
    } else {
        echo "<script>alert('Hapus Gagal: " . mysqli_error($konek) . "');</script>";
    }
}
?>
