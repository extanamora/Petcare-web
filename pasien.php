
<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include 'config/database.php';

$query = mysqli_query($conn, "
    SELECT pets.*,
    EXISTS (
        SELECT 1
        FROM examinations
        WHERE examinations.id_pet = pets.id_pet
    ) AS sudah_diperiksa
    FROM pets
    ORDER BY pets.id_pet DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pasien - PetCare</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- CSS PetCare -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">

        <div class="logo">
            <i class="bi bi-heart-pulse-fill"></i> PetCare
            <small>Extanamora Clinic</small>
        </div>

        <div class="menu-label">MENU UTAMA</div>

        <a href="index.php">
            <i class="bi bi-grid-fill"></i> Dashboard
        </a>

        <a href="pasien.php" class="active">
            <i class="bi bi-heart-fill"></i> Data Pasien
        </a>

        <a href="pemeriksaan.php">
            <i class="bi bi-clipboard2-pulse-fill"></i> Pemeriksaan
        </a>

        <div class="sidebar-bottom">
            <a href="logout.php" onclick="return konfirmasiLogout();">
                <i class="bi bi-box-arrow-left"></i> Logout
            </a>
        </div>

    </div>

    <!-- Konten Utama -->
    <main class="main">

        <!-- Header -->
        <div class="header">

            <div>
                <p class="welcome-text">DATA KLINIK PETCARE</p>
                <h1>Data Pasien</h1>
                <p class="subtitle">
                    Kelola data hewan yang terdaftar di klinik PetCare.
                </p>
            </div>

            <div class="admin">

                <div class="admin-icon">
                    <i class="bi bi-person-fill"></i>
                </div>

                <div>
                    <small>Login sebagai</small>
                    <strong>
                        <?php echo htmlspecialchars($_SESSION['username']); ?>
                    </strong>
                </div>

            </div>

        </div>

        <!-- Tabel Data Pasien -->
        <div class="content">

            <div class="content-header">

                <div>
                    <p class="section-label">INFORMASI PASIEN</p>
                    <h3>Daftar Pasien Hewan</h3>
                    <p class="section-subtitle">
                        Informasi seluruh hewan yang terdaftar di klinik.
                    </p>
                </div>

                <a href="tambah_pasien.php" class="btn btn-petcare">
                    <i class="bi bi-plus-circle"></i> Tambah Pasien
                </a>

            </div>

            <!-- Tabel -->
            <div class="table-responsive">

                <table class="table table-hover align-middle tabel-pasien">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Nama Hewan</th>
                            <th>Jenis Hewan</th>
                            <th>Nama Pemilik</th>
                            <th>Jenis Kelamin</th>
                            <th>Tanggal Lahir</th>
                            <th>Status Pemeriksaan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php
                        $no = 1;

                        if (mysqli_num_rows($query) > 0) {
                            while ($row = mysqli_fetch_assoc($query)) {
                        ?>

                        <tr>

                            <td><?php echo $no++; ?></td>

                            <!-- Foto Hewan -->
                            <td>
                                <?php if (
                                    !empty($row['foto']) &&
                                    file_exists('assets/uploads/' . $row['foto'])
                                ) { ?>

                                    <img
                                        src="assets/uploads/<?php echo htmlspecialchars($row['foto']); ?>"
                                        class="foto"
                                        alt="Foto hewan"
                                    >

                                <?php } else { ?>

                                    <div class="foto-kosong">
                                        <i class="bi bi-image"></i>
                                    </div>

                                <?php } ?>
                            </td>

                            <!-- Data Hewan -->
                            <td class="nama-hewan">
                                <i class="bi bi-paw-fill"></i>
                                <?php echo htmlspecialchars($row['nama_hewan']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['jenis_hewan']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['nama_pemilik']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['jenis_kelamin']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['tanggal_lahir'] ?? '-'); ?>
                            </td>

                            <!-- Status Pemeriksaan -->
                            <td>
                                <?php if ($row['sudah_diperiksa'] == 1) { ?>

                                    <span class="status-sudah">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Sudah Diperiksa
                                    </span>

                                <?php } else { ?>

                                    <span class="status-belum">
                                        <i class="bi bi-clock-fill"></i>
                                        Belum Diperiksa
                                    </span>

                                <?php } ?>
                            </td>

                            <!-- Tombol Aksi -->
                            <td class="aksi">

                                <a
                                    href="edit_pasien.php?id=<?php echo $row['id_pet']; ?>"
                                    class="btn-aksi edit"
                                    title="Edit pasien"
                                >
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <a
                                    href="hapus_pasien.php?id=<?php echo $row['id_pet']; ?>"
                                    class="btn-aksi hapus"
                                    title="Hapus pasien"
                                    onclick="return konfirmasiHapus();"
                                >
                                    <i class="bi bi-trash-fill"></i>
                                </a>

                            </td>

                        </tr>

                        <?php
                            }
                        } else {
                        ?>

                        <tr>
                            <td colspan="9" class="kosong">
                                <i class="bi bi-inbox"></i>
                                <p>Belum ada data pasien.</p>
                            </td>
                        </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

        <!-- Footer -->
        <footer class="footer">
            <p>
                PetCare Extanamora Clinic.
            </p>
        </footer>

    </main>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- JavaScript PetCare -->
    <script src="assets/js/script.js"></script>

</body>
</html>
