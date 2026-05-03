<?php
if (isset($_POST['btnSIMPAN'])) {
    $idPemohon = strtoupper(trim($_POST['txtIdPemohon']));

    // Validasi: harus diawali 'PH' dan 3 angka (contoh: PH001)
    if (!preg_match('/^PH\d{3}$/', $idPemohon)) {
        echo "<script>alert('ID harus diawali PH dan diikuti 3 digit angka, contoh: PH001');</script>";
        echo "<meta http-equiv='refresh' content='0;url=index.php?halaman=pemohonTambah'>";
        exit();
    }

    $sql_simpan = "INSERT INTO tb_surat (idPemohon, namaPemohon, jenisSurat, keperluan, statusSurat) VALUES (
        '$idPemohon',
        '" . $_POST['txtNamaPemohon'] . "',
        '" . $_POST['txtJenisSurat'] . "',
        '" . $_POST['txtKeperluan'] . "',
        '" . $_POST['txtStatus'] . "')";

    $query_simpan = mysqli_query($konek, $sql_simpan);

    if ($query_simpan) {
        echo "<script>alert('Simpan Berhasil');</script>";
        if ($_SESSION['ses_status'] == "chandra") {
            echo "<meta http-equiv='refresh' content='0;url=index.php?halaman=pemohonTampilUser'>";
        } else {
            echo "<meta http-equiv='refresh' content='0;url=index.php?halaman=pemohonTampil'>";
        }
    } else {
        echo "<script>alert('Simpan Gagal');</script>";
        if ($_SESSION['ses_status'] == "chandra") {
            echo "<meta http-equiv='refresh' content='0;url=index.php?halaman=pemohonTampilUser'>";
        } else {
            echo "<meta http-equiv='refresh' content='0;url=index.php?halaman=pemohonTampil'>";
        }
    }
} else if (isset($_POST['btnUBAH'])) {
    // proses ubah
    $sql_ubah = "UPDATE tb_surat SET
        namaPemohon = '" . $_POST['txtNamaPemohon'] . "',
        jenisSurat = '" . $_POST['txtJenisSurat'] . "',
        keperluan = '" . $_POST['txtKeperluan'] . "',
        statusSurat = '" . $_POST['txtStatus'] . "'
        WHERE idPemohon = '" . $_POST['txtIdPemohon'] . "'";

    $query_ubah = mysqli_query($konek, $sql_ubah);

    if ($query_ubah) {
        echo "<script>alert('Ubah Berhasil');</script>";
        echo "<meta http-equiv='refresh' content='0;url=index.php?halaman=pemohonTampil'>";
    } else {
        echo "<script>alert('Ubah Gagal');</script>";
        echo "<meta http-equiv='refresh' content='0;url=index.php?halaman=pemohonTampil'>";
    }
} else if (isset($_GET['kode'])) {
    // proses hapus
    $sql_hapus = "DELETE FROM tb_surat WHERE idPemohon = '" . $_GET['kode'] . "'";
    $query_hapus = mysqli_query($konek, $sql_hapus);

    if ($query_hapus) {
        echo "<script>alert('Hapus Berhasil');</script>";
        echo "<meta http-equiv='refresh' content='0;url=index.php?halaman=pemohonTampil'>";
    } else {
        echo "<script>alert('Hapus Gagal');</script>";
        echo "<meta http-equiv='refresh' content='0;url=index.php?halaman=pemohonTampil'>";
    }
}
