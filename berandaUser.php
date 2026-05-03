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
                <h1>Dashboard Desa Soneyan</h1>
                <h2>Selamat Datang, <?php echo $_SESSION['ses_username']; ?>!</h2>
                <p>
                    Sistem Informasi Desa Soneyan (Si Deson) adalah sebuah inovasi digital yang dikembangkan 
                    untuk meningkatkan pelayanan dan keterbukaan informasi di lingkungan Pemerintah Desa Soneyan.
                    Melalui platform ini, masyarakat dapat dengan mudah mengakses berbagai layanan administratif
                    seperti pengajuan surat, melihat informasi layanan desa, serta mengikuti perkembangan berita
                    dan kegiatan desa secara real-time.
                </p>
            </div>
        </section>

        <section class="card-container dashboard-home">
            <div class="card">
                <h3>Layanan Desa Soneyan</h3>
                <p>Daftar layanan yang tersedia di desa Soneyan.</p>
                <a href="?halaman=layananTampilUser" class="btn">Lihat Layanan</a>
            </div>
            <div class="card">
                <h3>Surat Permohonan</h3>
                <p>Ajukan surat untuk keperluan administratif Anda.</p>
                <a href="?halaman=pemohonTampilUser" class="btn">Ajukan Surat</a>
            </div>
            <div class="card">
                <h3>Berita Desa Soneyan</h3>
                <p>Informasi dan berita terbaru dari desa Soneyan.</p>
                <a href="?halaman=beritaTampilUser" class="btn">Baca Berita</a>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> Desa Soneyan. Sistem Informasi Desa.</p>
    </footer>
</body>

</html>