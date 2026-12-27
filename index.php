
<?php
session_start();

// Cek apakah admin sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include 'config/database.php';

// Menghitung jumlah seluruh pasien
$query_pasien = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pets");
$data_pasien = mysqli_fetch_assoc($query_pasien);
$total_pasien = $data_pasien['total'];

// Menghitung pasien yang sudah diperiksa
$query_sudah = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM pets
    WHERE EXISTS (
        SELECT 1 FROM examinations
        WHERE examinations.id_pet = pets.id_pet
    )
");
$data_sudah = mysqli_fetch_assoc($query_sudah);
$total_sudah = $data_sudah['total'];

// Menghitung pasien yang belum diperiksa
$query_belum = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM pets
    WHERE NOT EXISTS (
        SELECT 1 FROM examinations
        WHERE examinations.id_pet = pets.id_pet
    )
");
$data_belum = mysqli_fetch_assoc($query_belum);
$total_belum = $data_belum['total'];

// Data kalender
date_default_timezone_set('Asia/Jakarta');

$nama_bulan = [
    1 => 'Januari', 'Februari', 'Maret', 'April',
    'Mei', 'Juni', 'Juli', 'Agustus',
    'September', 'Oktober', 'November', 'Desember'
];

$bulan_sekarang = (int) date('n');
$tahun_sekarang = (int) date('Y');
$tanggal_sekarang = (int) date('j');

$jumlah_hari = (int) date('t');
$hari_pertama = (int) date('N', strtotime(
    "$tahun_sekarang-$bulan_sekarang-01"
));

// Mengambil 5 data pasien terbaru
$query_terbaru = mysqli_query($conn, "
    SELECT * FROM pets
    ORDER BY id_pet DESC
    LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard PetCare</title>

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

        <a href="index.php" class="active">
            <i class="bi bi-grid-fill"></i> Dashboard
        </a>

        <a href="pasien.php">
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
                <p class="welcome-text">SELAMAT DATANG DI PETCARE</p>
                <h1>Dashboard</h1>
                <p class="subtitle">
                    Kelola data pasien dan pemeriksaan hewan dengan mudah.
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


<!-- Kartu Statistik -->
<div class="row g-4 mb-4 align-items-stretch">

    <!-- Bagian Kiri -->
    <div class="col-12 col-lg-9">
        <div class="row g-4">

            <!-- Total Pasien -->
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="stat-card" style="height:210px !important; min-height:190px !important;">
                    <div class="stat-icon cream-icon">
                        <i class="bi bi-heart-fill"></i>
                    </div>
                    <p>Total Pasien</p>
                    <h2><?php echo $total_pasien; ?></h2>
                    <small>Seluruh hewan terdaftar</small>
                </div>
            </div>

            <!-- Sudah Diperiksa -->
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="stat-card" style="height:210px !important; min-height:190px !important;">
                    <div class="stat-icon green-icon">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                    <p>Sudah Diperiksa</p>
                    <h2><?php echo $total_sudah; ?></h2>
                    <small>Pasien sudah memiliki pemeriksaan</small>
                </div>
            </div>

            <!-- Belum Diperiksa -->
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="stat-card" style="height:210px !important; min-height:190px !important;">
                    <div class="stat-icon pink-icon">
                        <i class="bi bi-clock-fill"></i>
                    </div>
                    <p>Belum Diperiksa</p>
                    <h2><?php echo $total_belum; ?></h2>
                    <small>Pasien belum diperiksa</small>
                </div>
            </div>

            <!-- Jadwal Dokter Hewan -->
            <div class="col-12">
                <div style="
                    background:#fff8e9;
                    border:1px solid #e9dcc7;
                    border-radius:17px;
                    padding:20px;
                    width:100%;
                ">

                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:5px;">
                        <div>
                            <p style="margin:0 0 5px; color:#858575; font-size:11px;">
                                PROFIL KLINIK
                            </p>
                            <h3 style="margin:0; color:#355443; font-size:19px;">
                                Jadwal Dokter Hewan
                            </h3>
                        </div>

                        <div class="stat-icon green-icon">
                            <i class="bi bi-heart-pulse-fill"></i>
                        </div>
                    </div>

                    <!-- Dokter Pertama -->
                    <div class="jadwal-item" style="
                        padding:15px 0;
                        border-bottom:1px solid #eadbc2;
                    ">
                        <i class="bi bi-person" style="color:#557c68;"></i>
                        <div class="dokter-info">
                            <strong style="font-size:13px; color:#454b3e;">
                                Drh. Andini
                            </strong>
                            <small style="font-size:12px; color:#858575;">
                                Senin - Rabu
                            </small>
                        </div>
                        <span class="jam-dokter" style="color:#355443; font-size:12px;">
                            08.00 - 14.00
                        </span>
                    </div>

                    <!-- Dokter Kedua -->
                    <div class="jadwal-item" style="
                        padding:15px 0;
                        border-bottom:1px solid #eadbc2;
                    ">
                        <i class="bi bi-person" style="color:#557c68;"></i>
                        <div class="dokter-info">
                            <strong style="font-size:13px; color:#454b3e;">
                                Drh. Rizky
                            </strong>
                            <small style="font-size:12px; color:#858575;">
                                Kamis - Sabtu
                            </small>
                        </div>
                        <span class="jam-dokter" style="color:#355443; font-size:12px;">
                            09.00 - 15.00
                        </span>
                    </div>

                    <div style="font-size:11px; color:#858575; padding-top:12px;">
                        <i class="bi bi-calendar-x"></i>
                        Minggu: Libur
                    </div>

                </div>
            </div>

        </div>
    </div>

    <!-- Bagian Kanan: Kalender -->
    <div class="col-12 col-xl-3">
        <div class="stat-card calendar-card" style="min-height:460px !important; height:auto !important;">

            <div class="calendar-heading">
                <div>
                    <p>
                        Kalender
                    </p>

                    <h3>
                        <?= $nama_bulan[$bulan_sekarang] . ' ' . $tahun_sekarang ?>
                    </h3>
                </div>

                <div class="stat-icon green-icon">
                    <i class="bi bi-calendar3"></i>
                </div>
            </div>

            <div class="calendar-grid">

                <?php
                $nama_hari = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];

                foreach ($nama_hari as $hari) {
                    echo "<div class='calendar-day-name'>$hari</div>";
                }

                for ($i = 1; $i < $hari_pertama; $i++) {
                    echo "<div></div>";
                }

                for ($tanggal = 1; $tanggal <= $jumlah_hari; $tanggal++) {

                    $class = ($tanggal == $tanggal_sekarang)
                        ? "calendar-date hari-ini"
                        : "calendar-date";

                    echo "
                        <div class='$class'>
                            $tanggal
                        </div>
                    ";
                }
                ?>

            </div>

            <div class="petcare-friends">
                <div class="petcare-animals">
                    <span>🐱</span>
                    <span>🐶</span>
                </div>
                <p>PetCare Friends</p>
            </div>


        </div>
    </div>

</div>

        <!-- Tabel Pasien Terbaru -->
        <div class="content">

            <div class="content-header">
                <div>
                    <p class="section-label">INFORMASI PASIEN</p>
                    <h3>Data Pasien Terbaru</h3>
                    <p class="section-subtitle">
                        Lima data hewan yang terakhir ditambahkan.
                    </p>
                </div>

                <a href="pasien.php" class="btn btn-petcare">
                    Lihat Semua <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-index">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Hewan</th>
                            <th>Jenis Hewan</th>
                            <th>Nama Pemilik</th>
                            <th>Jenis Kelamin</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $no = 1;

                        if (mysqli_num_rows($query_terbaru) > 0) {
                            while ($row = mysqli_fetch_assoc($query_terbaru)) {
                        ?>
                            <tr>
                                <td><?php echo $no++; ?></td>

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
                            </tr>
                        <?php
                            }
                        } else {
                        ?>
                            <tr>
                                <td colspan="5" class="kosong">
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
            <p>PetCare Extanamora Clinic.</p>
        </footer>

    </main>

    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- JavaScript PetCare -->
    <script src="assets/js/script.js"></script>

</body>
</html>
