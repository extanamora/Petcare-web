
<?php
session_start();
include 'config/database.php';

// Jika sudah login, langsung ke dashboard
if (isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

$error = "";

// Proses login
if (isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Mencari akun berdasarkan username
    $query = mysqli_prepare(
        $conn,
        "SELECT * FROM users WHERE username = ?"
    );

    mysqli_stmt_bind_param($query, "s", $username);
    mysqli_stmt_execute($query);

    $result = mysqli_stmt_get_result($query);
    $user = mysqli_fetch_assoc($result);

    // Memeriksa password
if ($user && $password === $user['password']) {

    session_regenerate_id(true);

    $_SESSION['username'] = $user['username'];
    $_SESSION['id_user'] = $user['id_user'];

    header("Location: index.php");
    exit;

} else {
    $error = "Username atau password salah!";
}

mysqli_stmt_close($query);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="assets/css/login.css?v=2">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - PetCare</title>

    <link rel="stylesheet" href="assets/css/login.css">
</head>

<body>

<div class="login-container">

    <div class="login-box">

        <div class="logo">
            <h1>🐾 PetCare</h1>
            <p>Klinik Hewan Extanamora</p>
        </div>

        <h2>Selamat Datang!</h2>

        <p class="description">
            Silakan login untuk masuk ke sistem.
        </p>

        <?php if ($error != "") { ?>
            <div class="error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php } ?>

        <form method="POST" action="">

            <div class="form-group">
                <label>Username</label>
                <input
                    type="text"
                    name="username"
                    placeholder="Masukkan username"
                    required
                >
            </div>

            <div class="form-group">
                <label>Password</label>
                <input
                    type="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <button type="submit" name="login">
                <i class="bi bi-box-arrow-in-right"></i>
                Masuk
            </button>

        </form>

        <p class="footer">
            PetCare crafted with care by Extanamora
        </p>

    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
