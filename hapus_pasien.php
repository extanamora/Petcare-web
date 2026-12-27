
<?php
session_start();
// Memeriksa login admin
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
include 'config/database.php';
// Memeriksa apakah ID tersedia
if (isset($_GET['id'])) {
    // Mengambil ID pasien
    $id = (int) $_GET['id'];
    // Mengambil data pasien berdasarkan ID
    $query = mysqli_query($conn, "SELECT * FROM pets WHERE id_pet = $id");
    $data = mysqli_fetch_assoc($query);
    if ($data) {
        // Menghapus foto pasien jika tersedia
        if (!empty($data['foto']) &&
            file_exists("assets/uploads/" . $data['foto'])) {
            unlink("assets/uploads/" . $data['foto']);
        }
        // Menghapus data pasien dari database
        $hapus = mysqli_query($conn,
            "DELETE FROM pets WHERE id_pet = $id"
        );
        if ($hapus) {
            header("Location: pasien.php");
            exit;
        } else {
            echo "Data pasien gagal dihapus: " . mysqli_error($conn);
        }
    } else {
        echo "Data pasien tidak ditemukan.";
    }
} else {
    header("Location: pasien.php");
    exit;
}
?>
