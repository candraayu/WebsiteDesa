<?php
// dashboard.php
?>
<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SI DESON_202353080</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <main>
        <section class="hero-header">
            <div class="hero-box">
                <h1>Selamat Datang di Sistem Informasi Desa Soneyan</h1>
                <p>
                    Pusat informasi administrasi dan pelayanan masyarakat desa. Platform ini dirancang
                    untuk mempermudah pengelolaan data, pengajuan surat, monitoring pelayanan publik, 
                    serta penyebaran informasi penting yang dibutuhkan oleh warga dan perangkat desa.
                    Dengan sistem yang terintegrasi dan digital, admin desa dapat mengelola berbagai
                    kebutuhan administrasi secara efisien, transparan, dan real-time.
                </p>

            </div>
        </section>
        <section class="card-container dashboard-home">
            <div class="card">
                <h3>Data Warga Desa Soneyan</h3>
                <p>Kelola dan lihat data seluruh penduduk desa Soneyan.</p>
                <a href="?halaman=wargaTampil" class="btn">Lihat Data</a>
            </div>
            <div class="card">
                <h3>Surat Permohonan</h3>
                <p>Ajukan surat secara online untuk keperluan administratif.</p>
                <a href="?halaman=pemohonTampil" class="btn">Ajukan Surat</a>
            </div>
            <div class="card">
                <h3>Layanan Desa Soneyan</h3>
                <p>Daftar layanan yang tersedia di kantor desa Soneyan.</p>
                <a href="?halaman=layananTampil" class="btn">Lihat Layanan</a>
            </div>
            <div class="card">
                <h3>Berita Seputar Desa Soneyan</h3>
                <p>Informasi dan berita terbaru seputar desa dan warganya.</p>
                <a href="?halaman=beritaTampil" class="btn">Baca Berita</a>
            </div>
            <div class="card">
                <h3>Laporan Data Warga</h3>
                <p>Informasi data penduduk desa Soneyan.</p>
                <a href="?halaman=wargaLaporan" class="btn">Lihat Laporan</a>
            </div>
            <div class="card">
                <h3>Laporan Data Permohonan</h3>
                <p>Informasi data permohonan surat warga desa Soneyan.</p>
                <a href="?halaman=pemohonLaporan" class="btn">Lihat Laporan</a>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Desa Soneyan. Sistem Informasi Desa.</p>
    </footer>
</body>

</html>