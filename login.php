<?php
    session_start();
    session_destroy();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1,shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>SI DESON_202353080</title>
    <!-- Bootstrap core CSS -->
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom styles for this template -->
    <link href="css/simple-sidebar.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body class="login-page">
    <div class="login-container">
        <form method="POST" action="">
            <h1>HALAMAN LOGIN</h1>
            <input type="email" name="txtUsername" class="form-control" placeholder="Masukkan Username" required>
            <input type="password" name="txtPassword" class="form-control" placeholder="Masukkan Password" required>
            <button type="submit" name="btnLogin" class="btn btn-primary">Log In</button>
        </form>
    </div>
</body>

</html>
<?php
$konek = mysqli_connect("localhost", "root", "", "db_sideson");
if (isset($_POST['btnLogin'])) {
    $sql_login = "SELECT * FROM tb_pengguna WHERE email='" . $_POST['txtUsername'] . "' AND password='" . $_POST['txtPassword'] . "'";
    $query_login = mysqli_query($konek, $sql_login);
    $data_login = mysqli_fetch_array($query_login, MYSQLI_BOTH);
    $jumlah_login = mysqli_num_rows($query_login);

    if ($jumlah_login >= 1) {
        session_start();
        $_SESSION["ses_username"] = $data_login["email"];
        $_SESSION["ses_status"] = $data_login["status"];

        echo "<script>alert('Login Berhasil')</script>";
        echo "<meta http-equiv='refresh' content='0; url=index.php'>";
    } else {
        echo "<script>alert('Login Gagal')</script>";
        echo "<meta http-equiv='refresh' content='0; url=login.php'>";
    }
}
?>