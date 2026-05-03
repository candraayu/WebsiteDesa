<?php
session_start();
if (isset($_SESSION['ses_username']) == "") {
    echo "<meta http-equiv='refresh' content='0;url=login.php'>";
} else {
    $data_username = $_SESSION["ses_username"];
    $data_status = $_SESSION["ses_status"];
}
//memulai koneksi dengan database
$konek = mysqli_connect("localhost", "root", "", "db_sideson");
?>

<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>SI DESON_202353080</title>
    <!-- Favicon-->
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
    <!-- Core theme CSS (includes Bootstrap)-->
    <link href="css/styles.css" rel="stylesheet" />
    <!-- Gaya override -->
    <link rel="stylesheet" href="custom.css">
</head>

<body>
    <div class="d-flex" id="wrapper">
        <!-- Sidebar-->
        <div class="border-end bg-white" id="sidebar-wrapper">
            <div class="sidebar-heading border-bottom bg-light d-flex align-items-center gap-2">
                <img src="background/logo.png" alt="Logo Si Deson" width="45" height="45" />
                <strong>Si Deson</strong>
            </div>
            <div class="list-group list-group-flush">
                <?php
                if ($data_status == "chandra") {
                ?>
                    <a class="list-group-item list-group-item-action listgroup-item-light p-3" href="?halaman=berandaUser">Beranda</a>
                    <a class="list-group-item list-group-item-action listgroup-item-light p-3" href="?halaman=layananTampilUser">Layanan</a>
                    <a class="list-group-item list-group-item-action listgroup-item-light p-3" href="?halaman=pemohonTampilUser">Surat Permohonan</a>
                    <a class="list-group-item list-group-item-action listgroup-item-light p-3" href="?halaman=beritaTampilUser">Berita</a>
                <?php
                } elseif ($data_status == "admin") {
                ?>
                    <a class="list-group-item list-group-item-action listgroup-item-light p-3" href="?halaman=beranda">Beranda</a>
                    <a class="list-group-item list-group-item-action listgroup-item-light p-3" href="?halaman=wargaTampil">Data Warga</a>
                    <a class="list-group-item list-group-item-action listgroup-item-light p-3" href="?halaman=layananTampil">Layanan</a>
                    <a class="list-group-item list-group-item-action listgroup-item-light p-3" href="?halaman=pemohonTampil">Surat Permohonan</a>
                    <a class="list-group-item list-group-item-action listgroup-item-light p-3" href="?halaman=beritaTampil">Berita</a>
                    <a class="list-group-item list-group-item-action listgroup-item-light p-3" href="?halaman=wargaLaporan">Laporan Data Warga</a>
                    <a class="list-group-item list-group-item-action listgroup-item-light p-3" href="?halaman=pemohonLaporan">Laporan Data Permohonan</a>
                <?php
                }
                ?>
                <a class="list-group-item list-group-item-action list-group-item-light p-3"
                    href="login.php">Log Out</a>
            </div>
        </div>
        <!-- Page content wrapper-->
        <div id="page-content-wrapper">
            <!-- Top Navigation -->
            <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
                <div class="container-fluid">
                    <button class="btn" id="sidebarToggle">☰</button>
                    <div class="collapse navbar-collapse">
                        <ul class="navbar-nav ms-auto mt-2 mt-lg-0">
                            <?php if ($data_status == "admin") { ?>
                                <li class="nav-item"><a class="nav-link" href="?halaman=beranda">Beranda</a></li>
                                <li class="nav-item"><a class="nav-link" href="?halaman=wargaTampil">Data Warga</a></li>
                                <li class="nav-item"><a class="nav-link" href="?halaman=layananTampil">Layanan</a></li>
                                <li class="nav-item"><a class="nav-link" href="?halaman=pemohonTampil">Permohonan</a></li>
                                <li class="nav-item"><a class="nav-link" href="?halaman=beritaTampil">Berita</a></li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">Laporan</a>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                        <li><a class="dropdown-item" href="?halaman=wargaLaporan">Laporan Warga</a></li>
                                        <li><a class="dropdown-item" href="?halaman=pemohonLaporan">Laporan Permohonan</a></li>
                                    </ul>
                                </li>
                            <?php } elseif ($data_status == "chandra") { ?>
                                <li class="nav-item"><a class="nav-link" href="?halaman=berandaUser">Beranda</a></li>
                                <li class="nav-item"><a class="nav-link" href="?halaman=layananTampilUser">Layanan</a></li>
                                <li class="nav-item"><a class="nav-link" href="?halaman=pemohonTampilUser">Permohonan</a></li>
                                <li class="nav-item"><a class="nav-link" href="?halaman=beritaTampilUser">Berita</a></li>
                            <?php } ?>
                        </ul>
                    </div>
                </div>
            </nav>
            <!-- Page content-->
            <div class="container-fluid">
                <!-- Menjadikan halaman web dinamis,
                    dengan menjadikan halaman lain yang dipanggil sebagai sebuah
                    konten dari index.php-->
                <?php
                if (isset($_GET['halaman'])) {
                    $hal = $_GET['halaman'];
                    switch ($hal) {
                        case 'beranda': //jika memanggil halaman=berandamaka...
                            include "beranda.php"; //menampilkan fileberanda.php ini admin
                            break;
                        case 'berandaUser': //beranda user=chandra
                            include "berandaUser.php";
                            break;
                        case 'layananTampilUser': //layanan user=chandra
                            include "layananTampilUser.php";
                            break;
                        case 'pemohonTampilUser': //pemohon surat user=chandra
                            include "pemohonTampilUser.php";
                            break;
                        case 'beritaTampilUser': //berita user=chandra
                            include "beritaTampilUser.php";
                            break;
                        case 'wargaTampil': //hlaman warga hanya untuk admin
                            include "wargaTampil.php";
                            break;
                        case 'wargaTambah':
                            include "wargaTambah.php";
                            break;
                        case 'wargaAksi':
                            include "wargaAksi.php";
                            break;
                        case 'wargaUbah':
                            include "wargaUbah.php";
                            break;
                        case 'pemohonTampil': //pemohon surat admin
                            include "pemohonTampil.php";
                            break;
                        case 'pemohonTambah':
                            include "pemohonTambah.php";
                            break;
                        case 'pemohonAksi':
                            include "pemohonAksi.php";
                            break;
                        case 'pemohonUbah':
                            include "pemohonUbah.php";
                            break;
                        case 'layananTampil': //layanan admin
                            include "layananTampil.php";
                            break;
                        case 'layananTambah':
                            include "layananTambah.php";
                            break;
                        case 'layananAksi':
                            include "layananAksi.php";
                            break;
                        case 'layananUbah':
                            include "layananUbah.php";
                            break;
                        case 'layananHapus':
                            include "layananHapus.php";
                            break;
                        case 'beritaTampil': //berita admin
                            include "beritaTampil.php";
                            break;
                        case 'beritaTambah':
                            include "beritaTambah.php";
                            break;
                        case 'beritaAksi':
                            include "beritaAksi.php";
                            break;
                        case 'beritaUbah':
                            include "beritaUbah.php";
                            break;
                        case 'beritaHapus':
                            include "beritaHapus.php";
                            break;
                        case 'wargaLaporan': //laporan admin
                            include "wargaLaporan.php";
                            break;
                        case 'pemohonLaporan':
                            include "pemohonLaporan.php";
                            break;
                        default: //jika memanggil halaman tidak adamaka...
                            echo "<center><h3> ERROR !</h3></center>";
                            //menampilkan pesan error
                            break;
                    }
                } else {
                    if ($data_status == "chandra") { //menampilkan beranda sesuai user chandra atau admin
                        include "berandaUser.php";
                    } else {
                        include "beranda.php";
                    }
                }
                ?>
            </div>
        </div>
    </div>
    <!-- Bootstrap core JS-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Core theme JS-->
    <script src="js/scripts.js"></script>
</body>

</html>