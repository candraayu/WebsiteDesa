<head>
    <link rel="stylesheet" href="style.css">
</head>

<?php
//perintah untuk menampilkan data dari tb_warga ke komponen input form dengan acuan kode yang didapat dari halaman wargaTampil
if (isset($_GET['kode'])) {
    $sql_cek = "SELECT * FROM tb_warga WHERE nik='" . $_GET['kode'] . "'";
    $query_cek = mysqli_query($konek, $sql_cek);
    $data_cek = mysqli_fetch_array($query_cek, MYSQLI_BOTH);
}
?>
<form action="?halaman=wargaAksi" method="post" enctype="multipart/formdata">
    <center>
        <h2>UBAH DATA WARGA</h2>
    </center>
    <div class="form-group">
        <label>NIK :</label>
        <input type="text" class="form-control" name="txtNik"
            value="<?php echo $data_cek['nik']; ?>" required minlength="16" maxlength="16"
            pattern="\d{16}" title="NIK harus terdiri dari 16 digit angka" readonly>
    </div>

    <div class="form-group">
        <label>NAMA :</label>
        <input type="text" class="form-control" name="txtNama"
            value="<?php echo $data_cek['nama']; ?>" required>
    </div>

    <div class="form-group">
        <label>TEMPAT LAHIR :</label>
        <input type="text" class="form-control" name="txtTempatLahir"
            value="<?php echo $data_cek['tempatLahir']; ?>" required>
    </div>

    <div class="form-group">
        <label>TANGGAL LAHIR :</label>
        <input type="date" class="form-control" name="txtTanggalLahir"
            value="<?php echo $data_cek['tanggalLahir']; ?>" required>
    </div>

    <div class="form-group">
        <label>JENIS KELAMIN :</label><br>
        <input type="radio" name="txtJekel" value="Laki-laki"
            <?php if ($data_cek['jekel'] == 'Laki-laki') echo 'checked'; ?> required> Laki-laki
        <input type="radio" name="txtJekel" value="Perempuan"
            <?php if ($data_cek['jekel'] == 'Perempuan') echo 'checked'; ?> required> Perempuan
    </div>

    <div class="form-group">
        <label>ALAMAT :</label>
        <input type="text" class="form-control" name="txtAlamat"
            value="<?php echo $data_cek['alamat']; ?>" required>
    </div>

    <div class="form-group">
        <label>AGAMA :</label>
        <select class="form-control" name="txtAgama" required>
            <option value="">-- Pilih Agama --</option>
            <?php
            $agama_options = ["Islam", "Kristen", "Katolik", "Hindu", "Buddha", "Konghucu"];
            foreach ($agama_options as $agama) {
                $selected = ($data_cek['agama'] == $agama) ? 'selected' : '';
                echo "<option value=\"$agama\" $selected>$agama</option>";
            }
            ?>
        </select>
    </div>
    <div class="form-group">
        <button type="submit" class="btn btn-warning btn-sm"
            name="btnUBAH">UBAH</button>
        <a href="?halaman=wargaTampil" class='btn btn-dark btnsm'>BATAL</a>
    </div>
</form>