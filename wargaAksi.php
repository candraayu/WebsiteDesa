<?php
if (isset($_POST['btnSIMPAN'])) {
    $nik = $_POST['txtNik'];

    // Validasi panjang NIK = 16 digit dan hanya angka
    if (strlen($nik) != 16 || !ctype_digit($nik)) {
        echo "<script>alert('NIK harus terdiri dari 16 digit angka');</script>";
        echo "<meta http-equiv='refresh' content='0;url=index.php?halaman=wargaTambah'>";
        exit();
    }

    // Lanjut simpan jika valid
    $sql_simpan = "INSERT INTO tb_warga(nik, nama, tempatLahir, tanggalLahir, jekel, alamat, agama) VALUES (
        '$nik',
        '" . $_POST['txtNama'] . "',
        '" . $_POST['txtTempatLahir'] . "',
        '" . $_POST['txtTanggalLahir'] . "',
        '" . $_POST['txtJekel'] . "',
        '" . $_POST['txtAlamat'] . "',
        '" . $_POST['txtAgama'] . "')";
    $query_simpan = mysqli_query($konek, $sql_simpan);

    if ($query_simpan) {
        echo "<script>alert('Simpan Berhasil');</script>";
        echo "<meta http-equiv='refresh' content='0;url=index.php?halaman=wargaTampil'>";
    } else {
        echo "<script>alert('Simpan Gagal');</script>";
        echo "<meta http-equiv='refresh' content='0;url=index.php?halaman=wargaTampil'>";
    }
} else if (isset($_POST['btnUBAH'])) {
    // proses ubah
    $sql_ubah = "UPDATE tb_warga SET
        nama='" . $_POST['txtNama'] . "',
        tempatLahir='" . $_POST['txtTempatLahir'] . "',
        tanggalLahir='" . $_POST['txtTanggalLahir'] . "',
        jekel='" . $_POST['txtJekel'] . "',
        alamat='" . $_POST['txtAlamat'] . "',
        agama='" . $_POST['txtAgama'] . "'
        WHERE nik='" . $_POST['txtNik'] . "'";
    $query_ubah = mysqli_query($konek, $sql_ubah);

    if ($query_ubah) {
        echo "<script>alert('Ubah Berhasil');</script>";
        echo "<meta http-equiv='refresh' content='0;url=index.php?halaman=wargaTampil'>";
    } else {
        echo "<script>alert('Ubah Gagal');</script>";
        echo "<meta http-equiv='refresh' content='0;url=index.php?halaman=wargaTampil'>";
    }
} else {
    //mulai proses hapus
    if (isset($_GET['kode'])) {
        $sql_hapus = "DELETE FROM tb_warga WHERE nik='" . $_GET['kode'] . "'";
        $query_hapus = mysqli_query($konek, $sql_hapus);
        if ($query_hapus) {
            echo "<script>alert('Hapus Berhasil')</script>";
            echo "<meta http-equiv='refresh' content='0;url=index.php?halaman=wargaTampil'>";
        } else {
            echo "<script>alert('Hapus Gagal')</script>";
            echo "<meta http-equiv='refresh' content='0;url=index.php?halaman=wargaTampil'>";
        }
    }
    //selesai proses hapus
}
