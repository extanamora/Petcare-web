
<?php
session_start();

// Cek apakah admin sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include 'config/database.php';

// Cek apakah ID pemeriksaan tersedia
if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    // Menghapus data pemeriksaan berdasarkan ID
    $stmt = mysqli_prepare($conn, "
        DELETE FROM examinations
        WHERE id_pemeriksaan = ?
    ");

    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: pemeriksaan.php?status=dihapus");
        exit;
    } else {
        echo "Gagal menghapus data pemeriksaan.";
    }

} else {
    header("Location: pemeriksaan.php");
    exit;
}
?>
