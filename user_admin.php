
<?php
include 'config/database.php';

$username = "admin";
$password = password_hash("admin", PASSWORD_DEFAULT);

// Cek apakah username sudah tersedia
$cek = mysqli_prepare(
    $conn,
    "SELECT id_user FROM users WHERE username = ?"
);

mysqli_stmt_bind_param($cek, "s", $username);
mysqli_stmt_execute($cek);
$result = mysqli_stmt_get_result($cek);

if (mysqli_num_rows($result) > 0) {
    echo "User admin sudah tersedia!";
} else {

    $query = mysqli_prepare(
        $conn,
        "INSERT INTO users (username, password)
         VALUES (?, ?)"
    );

    mysqli_stmt_bind_param(
        $query,
        "ss",
        $username,
        $password
    );

    if (mysqli_stmt_execute($query)) {
        echo "Data admin berhasil ditambahkan!";
    } else {
        echo "Gagal menambahkan admin!";
    }

    mysqli_stmt_close($query);
}

mysqli_stmt_close($cek);
?>
