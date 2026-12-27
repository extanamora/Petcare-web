
<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include 'config/database.php';

$pesan = "";

if (isset($_POST['simpan'])) {

    $nama_hewan = mysqli_real_escape_string($conn, $_POST['nama_hewan']);

    $jenis_hewan = $_POST['jenis_hewan'];

    if ($jenis_hewan == 'Lainnya') {
        $jenis_hewan = $_POST['jenis_hewan_lainnya'];
    }

    $jenis_hewan = mysqli_real_escape_string($conn, $jenis_hewan);
    $nama_pemilik = mysqli_real_escape_string($conn, $_POST['nama_pemilik']);
    $jenis_kelamin = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);
    $tanggal_lahir = $_POST['tanggal_lahir'];

    $foto = "";

    if (!empty($_FILES['foto']['name'])) {

        $nama_foto = $_FILES['foto']['name'];
        $tmp_foto = $_FILES['foto']['tmp_name'];

        $ekstensi = strtolower(pathinfo($nama_foto, PATHINFO_EXTENSION));
        $ekstensi_diizinkan = ['jpg', 'jpeg', 'png'];

        if (!in_array($ekstensi, $ekstensi_diizinkan)) {

            $pesan = "Format foto harus JPG, JPEG, atau PNG.";

        } else {

            $foto = time() . "_" . basename($nama_foto);

            if (!move_uploaded_file($tmp_foto, "assets/uploads/" . $foto)) {
                $pesan = "Foto gagal diunggah.";
                $foto = "";
            }
        }
    }

    if ($pesan == "") {

        $query = mysqli_query($conn, "INSERT INTO pets
            (nama_hewan, jenis_hewan, nama_pemilik, jenis_kelamin, tanggal_lahir, foto)
            VALUES
            ('$nama_hewan', '$jenis_hewan', '$nama_pemilik',
            '$jenis_kelamin', '$tanggal_lahir', '$foto')");

        if ($query) {
            header("Location: pasien.php");
            exit;
        } else {
            $pesan = "Data gagal disimpan: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pasien - PetCare</title>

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
            <small>Extanaora Clinic</small>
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
                <h1>Tambah Pasien</h1>
                <p class="subtitle">
                    Masukkan informasi hewan yang akan didaftarkan.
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

        <!-- Form Tambah Pasien -->
        <div class="form-box">

            <div class="form-heading">
                <div class="form-heading-icon">
                    <i class="bi bi-plus-circle-fill"></i>
                </div>

                <div>
                    <h3>Formulir Pasien Hewan</h3>
                    <p>Lengkapi data hewan dengan benar.</p>
                </div>
            </div>

            <hr>

            <!-- Pesan Error -->
            <?php if ($pesan != "") { ?>
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-circle"></i>
                    <?php echo htmlspecialchars($pesan); ?>
                </div>
            <?php } ?>

            <form method="POST" enctype="multipart/form-data">

                <!-- Nama Hewan -->
                <div class="form-group">
                    <label>Nama Hewan</label>

                    <input
                        type="text"
                        name="nama_hewan"
                        class="form-control"
                        placeholder="Contoh: Milo"
                        required
                        value="<?php echo htmlspecialchars($_POST['nama_hewan'] ?? ''); ?>"
                    >
                </div>

                <!-- Jenis Hewan -->
                <div class="form-group">
                    <label>Jenis Hewan</label>

                    <select
                        name="jenis_hewan"
                        id="jenis_hewan"
                        class="form-select"
                        required
                    >
                        <option value="">-- Pilih Jenis Hewan --</option>

                        <option value="Kucing">Kucing</option>
                        <option value="Anjing">Anjing</option>
                        <option value="Kelinci">Kelinci</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

                <!-- Jenis Hewan Lainnya -->
                <div
                    class="form-group"
                    id="jenis_lainnya"
                    style="display: none;"
                >
                    <label>Masukkan Jenis Hewan Lainnya</label>

                    <input
                        type="text"
                        name="jenis_hewan_lainnya"
                        id="input_lainnya"
                        class="form-control"
                        placeholder="Contoh: Hamster, Burung, Kura-kura"
                    >
                </div>

                <!-- Nama Pemilik -->
                <div class="form-group">
                    <label>Nama Pemilik</label>

                    <input
                        type="text"
                        name="nama_pemilik"
                        class="form-control"
                        placeholder="Masukkan nama pemilik"
                        required
                        value="<?php echo htmlspecialchars($_POST['nama_pemilik'] ?? ''); ?>"
                    >
                </div>

                <!-- Jenis Kelamin -->
                <div class="form-group">
                    <label>Jenis Kelamin</label>

                    <div class="radio-group">

                        <label>
                            <input
                                type="radio"
                                name="jenis_kelamin"
                                value="Jantan"
                                required
                            >
                            Jantan
                        </label>

                        <label>
                            <input
                                type="radio"
                                name="jenis_kelamin"
                                value="Betina"
                            >
                            Betina
                        </label>

                    </div>
                </div>

                <!-- Tanggal Lahir -->
                <div class="form-group">
                    <label>Tanggal Lahir</label>

                    <input
                        type="date"
                        name="tanggal_lahir"
                        class="form-control"
                    >
                </div>

                <!-- Foto Hewan -->
                <div class="form-group">
                    <label>Foto Hewan</label>

                    <input
                        type="file"
                        name="foto"
                        class="form-control"
                        accept=".jpg,.jpeg,.png"
                    >

                    <small class="form-hint">
                        Format foto yang diperbolehkan: JPG, JPEG, dan PNG.
                    </small>
                </div>

                <!-- Tombol -->
                <div class="form-actions">

                    <button type="submit" name="simpan" class="btn btn-petcare">
                        <i class="bi bi-save"></i> Simpan Data
                    </button>

                    <a href="pasien.php" class="btn btn-kembali">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>

                </div>

            </form>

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

    <!-- JavaScript Jenis Hewan -->
    <script>
        const pilihanHewan = document.getElementById('jenis_hewan');
        const kolomLainnya = document.getElementById('jenis_lainnya');
        const inputLainnya = document.getElementById('input_lainnya');

        pilihanHewan.addEventListener('change', function() {

            if (this.value === 'Lainnya') {

                kolomLainnya.style.display = 'block';
                inputLainnya.required = true;

            } else {

                kolomLainnya.style.display = 'none';
                inputLainnya.required = false;
                inputLainnya.value = '';

            }

        });
    </script>

</body>
</html>
