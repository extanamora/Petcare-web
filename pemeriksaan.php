
<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include 'config/database.php';

// Proses perubahan status jadwal kontrol
if (isset($_POST['ubah_status_jadwal'])) {

    $id_jadwal = (int) $_POST['id_jadwal'];
    $status_baru = $_POST['status_baru'] ?? '';

    $status_valid = ['Selesai', 'Terlewat', 'Dibatalkan'];

    if (in_array($status_baru, $status_valid, true)) {

        $stmt = mysqli_prepare($conn, "
            UPDATE appointments
            SET status = ?
            WHERE id_jadwal = ?
        ");

        mysqli_stmt_bind_param($stmt, "si", $status_baru, $id_jadwal);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    header("Location: pemeriksaan.php");
    exit;
}

$pesan = "";
$mode_edit = false;
$data_edit = null;

// EDIT PEMERIKSAAN
if (isset($_GET['edit'])) {
    $id_edit = (int) $_GET['edit'];

    $query_edit = mysqli_query($conn, "
        SELECT * FROM examinations
        WHERE id_pemeriksaan = $id_edit
    ");

    $data_edit = mysqli_fetch_assoc($query_edit);

    if ($data_edit) {
        $mode_edit = true;
    } else {
        header("Location: pemeriksaan.php");
        exit;
    }
}

// SIMPAN PEMERIKSAAN
if (isset($_POST['simpan'])) {

    $id_pet = (int) $_POST['id_pet'];
    $tanggal = $_POST['tanggal_pemeriksaan'];
    $keluhan = $_POST['keluhan'];
    $diagnosis = $_POST['diagnosis'];
    $tindakan = $_POST['tindakan'];

    $stmt = mysqli_prepare($conn, "
        INSERT INTO examinations
        (id_pet, tanggal_pemeriksaan, keluhan, diagnosis, tindakan)
        VALUES (?, ?, ?, ?, ?)
    ");

    mysqli_stmt_bind_param(
        $stmt,
        "issss",
        $id_pet,
        $tanggal,
        $keluhan,
        $diagnosis,
        $tindakan
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: pemeriksaan.php?status=berhasil");
        exit;
    } else {
        $pesan = "Gagal menyimpan pemeriksaan.";
    }

    mysqli_stmt_close($stmt);
}

// UPDATE PEMERIKSAAN
elseif (isset($_POST['update'])) {

    $id = (int) $_POST['id_pemeriksaan'];
    $id_pet = (int) $_POST['id_pet'];
    $tanggal = $_POST['tanggal_pemeriksaan'];
    $keluhan = $_POST['keluhan'];
    $diagnosis = $_POST['diagnosis'];
    $tindakan = $_POST['tindakan'];

    $stmt = mysqli_prepare($conn, "
        UPDATE examinations
        SET id_pet = ?,
            tanggal_pemeriksaan = ?,
            keluhan = ?,
            diagnosis = ?,
            tindakan = ?
        WHERE id_pemeriksaan = ?
    ");

    mysqli_stmt_bind_param(
        $stmt,
        "issssi",
        $id_pet,
        $tanggal,
        $keluhan,
        $diagnosis,
        $tindakan,
        $id
    );

    if (mysqli_stmt_execute($stmt)) {
        header("Location: pemeriksaan.php?status=diubah");
        exit;
    } else {
        $pesan = "Gagal memperbarui pemeriksaan.";
    }

    mysqli_stmt_close($stmt);
}

// SIMPAN JADWAL KONTROL
elseif (isset($_POST['simpan_jadwal'])) {

    $id_pemeriksaan = (int) $_POST['id_pemeriksaan'];
    $tanggal_kontrol = $_POST['tanggal_kontrol'];
    $jam_kontrol = $_POST['jam_kontrol'];
    $keterangan = trim($_POST['keterangan']);

    if (
        empty($id_pemeriksaan) ||
        empty($tanggal_kontrol) ||
        empty($jam_kontrol)
    ) {
        $pesan = "Pemeriksaan, tanggal, dan jam kontrol wajib diisi!";
    } else {

        $stmt = mysqli_prepare($conn, "
            INSERT INTO appointments
            (id_pemeriksaan, tanggal_kontrol, jam_kontrol, keterangan)
            VALUES (?, ?, ?, ?)
        ");

        mysqli_stmt_bind_param(
            $stmt,
            "isss",
            $id_pemeriksaan,
            $tanggal_kontrol,
            $jam_kontrol,
            $keterangan
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: pemeriksaan.php?status=jadwal_berhasil");
            exit;
        } else {
            $pesan = "Gagal menyimpan jadwal kontrol.";
        }

        mysqli_stmt_close($stmt);
    }
}

// PESAN
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'berhasil') {
        $pesan = "Data pemeriksaan berhasil ditambahkan!";
    } elseif ($_GET['status'] == 'diubah') {
        $pesan = "Data pemeriksaan berhasil diperbarui!";
    } elseif ($_GET['status'] == 'dihapus') {
        $pesan = "Data pemeriksaan berhasil dihapus!";
    } elseif ($_GET['status'] == 'jadwal_berhasil') {
        $pesan = "Jadwal kontrol berhasil ditambahkan!";
    }
}

// DATA PASIEN
$query_pasien = mysqli_query($conn, "
    SELECT * FROM pets ORDER BY nama_hewan ASC
");

// DATA PEMERIKSAAN UNTUK PILIHAN JADWAL
$query_pemeriksaan = mysqli_query($conn, "
    SELECT
        e.id_pemeriksaan,
        e.tanggal_pemeriksaan,
        p.nama_hewan,
        p.nama_pemilik
    FROM examinations e
    INNER JOIN pets p ON e.id_pet = p.id_pet
    ORDER BY e.tanggal_pemeriksaan DESC
");

// RIWAYAT PEMERIKSAAN
$query = mysqli_query($conn, "
    SELECT
        examinations.*,
        pets.nama_hewan,
        pets.nama_pemilik
    FROM examinations
    INNER JOIN pets
        ON examinations.id_pet = pets.id_pet
    ORDER BY examinations.tanggal_pemeriksaan DESC
");

// TABEL JADWAL KONTROL
$query_jadwal = mysqli_query($conn, "
    SELECT
        a.id_jadwal,
        a.id_pemeriksaan,
        a.tanggal_kontrol,
        a.jam_kontrol,
        a.keterangan,
        a.status,
        p.nama_hewan,
        p.nama_pemilik
    FROM appointments a
    INNER JOIN examinations e
        ON a.id_pemeriksaan = e.id_pemeriksaan
    INNER JOIN pets p
        ON e.id_pet = p.id_pet
    ORDER BY a.tanggal_kontrol ASC, a.jam_kontrol ASC
");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pemeriksaan - PetCare</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar">

        <div class="logo">
            <i class="bi bi-heart-pulse-fill"></i> PetCare
            <small>Extanamora Clinic</small>
        </div>

        <div class="menu-label">MENU UTAMA</div>

        <a href="index.php">
            <i class="bi bi-grid-fill"></i> Dashboard
        </a>

        <a href="pasien.php">
            <i class="bi bi-heart-fill"></i> Data Pasien
        </a>

        <a href="pemeriksaan.php" class="active">
            <i class="bi bi-clipboard2-pulse-fill"></i> Pemeriksaan
        </a>

        <div class="sidebar-bottom">
            <a href="logout.php" onclick="return confirm('Yakin ingin logout?');">
                <i class="bi bi-box-arrow-left"></i> Logout
            </a>
        </div>

    </div>

    <!-- KONTEN UTAMA -->
    <main class="main">

        <!-- HEADER -->
        <div class="header">

            <div>
                <p class="welcome-text">DATA KLINIK PETCARE</p>

                <h1>Riwayat Pemeriksaan</h1>

                <p class="subtitle">
                    Kelola riwayat pemeriksaan pasien hewan di klinik PetCare.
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

        <!-- PESAN -->
        <?php if ($pesan != "") { ?>
            <div class="alert alert-success">
                <i class="bi bi-check-circle-fill"></i>
                <?php echo htmlspecialchars($pesan); ?>
            </div>
        <?php } ?>

        <!-- TABEL RIWAYAT PEMERIKSAAN -->
        <div class="content">

            <div class="content-header">
                <h3>
                    <i class="bi bi-journal-medical"></i>
                    Daftar Riwayat Pemeriksaan
                </h3>
            </div>

            <div class="table-wrapper">
                <div class="table-responsive">

                    <table class="table table-hover">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal Pemeriksaan</th>
                                <th>Nama Hewan</th>
                                <th>Nama Pemilik</th>
                                <th>Keluhan</th>
                                <th>Diagnosis</th>
                                <th>Tindakan</th>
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

                                    <td>
                                        <?php echo htmlspecialchars($row['tanggal_pemeriksaan']); ?>
                                    </td>

                                    <td>
                                        <strong>
                                            <?php echo htmlspecialchars($row['nama_hewan']); ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($row['nama_pemilik']); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($row['keluhan']); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($row['diagnosis']); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($row['tindakan']); ?>
                                    </td>

                                    <td class="aksi">

                                        <a
                                            href="pemeriksaan.php?edit=<?php echo $row['id_pemeriksaan']; ?>#form-pemeriksaan"
                                            class="btn-edit"
                                        >
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>

                                        <a
                                            href="hapus_pemeriksaan.php?id=<?php echo $row['id_pemeriksaan']; ?>"
                                            class="btn-hapus"
                                            onclick="return confirm('Yakin ingin menghapus pemeriksaan ini?')"
                                        >
                                            <i class="bi bi-trash"></i> Hapus
                                        </a>

                                    </td>
                                </tr>

                            <?php
                                }
                            } else {
                            ?>

                                <tr>
                                    <td colspan="8" class="kosong">
                                        <i class="bi bi-clipboard2-x"></i>
                                        Belum ada riwayat pemeriksaan.
                                    </td>
                                </tr>

                            <?php } ?>

                        </tbody>

                    </table>

                </div>
            </div>

        </div>

        <!-- FORM TAMBAH / EDIT PEMERIKSAAN -->
        <div class="content" id="form-pemeriksaan">

            <div class="form-heading">

                <div class="form-heading-icon">
                    <i class="bi bi-plus-circle-fill"></i>
                </div>

                <div>
                    <h3>
                        <?php echo $mode_edit ? 'Edit Pemeriksaan' : 'Tambah Pemeriksaan'; ?>
                    </h3>

                    <p>
                        <?php
                        echo $mode_edit
                            ? 'Perbarui informasi pemeriksaan hewan.'
                            : 'Masukkan informasi pemeriksaan pasien hewan.';
                        ?>
                    </p>
                </div>

            </div>

            <hr style="border-color: #eadbc5; margin-bottom: 25px;">

            <form method="POST">

                <?php if ($mode_edit) { ?>
                    <input
                        type="hidden"
                        name="id_pemeriksaan"
                        value="<?php echo $data_edit['id_pemeriksaan']; ?>"
                    >
                <?php } ?>

                <div class="form-group">

                    <label>Nama Hewan</label>

                    <select name="id_pet" class="form-select" required>

                        <option value="">-- Pilih Hewan --</option>

                        <?php while ($pasien = mysqli_fetch_assoc($query_pasien)) { ?>

                            <option
                                value="<?php echo $pasien['id_pet']; ?>"
                                <?php
                                if ($mode_edit && $data_edit['id_pet'] == $pasien['id_pet']) {
                                    echo "selected";
                                }
                                ?>
                            >
                                <?php echo htmlspecialchars($pasien['nama_hewan']); ?>
                                - <?php echo htmlspecialchars($pasien['nama_pemilik']); ?>
                            </option>

                        <?php } ?>

                    </select>

                </div>

                <div class="form-group">

                    <label>Tanggal Pemeriksaan</label>

                    <input
                        type="date"
                        name="tanggal_pemeriksaan"
                        class="form-control"
                        value="<?php echo $mode_edit
                            ? htmlspecialchars($data_edit['tanggal_pemeriksaan'])
                            : date('Y-m-d'); ?>"
                        required
                    >

                </div>

                <div class="form-group">

                    <label>Keluhan</label>

                    <textarea
                        name="keluhan"
                        class="form-control"
                        placeholder="Masukkan keluhan hewan..."
                        required><?php echo $mode_edit
                            ? htmlspecialchars($data_edit['keluhan'])
                            : ''; ?></textarea>

                </div>

                <div class="form-group">

                    <label>Diagnosis</label>

                    <textarea
                        name="diagnosis"
                        class="form-control"
                        placeholder="Masukkan hasil diagnosis..."
                        required><?php echo $mode_edit
                            ? htmlspecialchars($data_edit['diagnosis'])
                            : ''; ?></textarea>

                </div>

                <div class="form-group">

                    <label>Tindakan</label>

                    <textarea
                        name="tindakan"
                        class="form-control"
                        placeholder="Masukkan tindakan yang diberikan..."
                        required><?php echo $mode_edit
                            ? htmlspecialchars($data_edit['tindakan'])
                            : ''; ?></textarea>

                </div>

                <div class="form-actions">

                    <button
                        type="submit"
                        name="<?php echo $mode_edit ? 'update' : 'simpan'; ?>"
                        class="btn btn-petcare"
                    >
                        <i class="bi bi-save"></i>

                        <?php echo $mode_edit
                            ? 'Update Pemeriksaan'
                            : 'Simpan Pemeriksaan'; ?>
                    </button>

                    <?php if ($mode_edit) { ?>

                        <a href="pemeriksaan.php" class="btn btn-kembali">
                            <i class="bi bi-x-circle"></i> Batal
                        </a>

                    <?php } ?>

                </div>

            </form>

        </div>

        <!-- FORM JADWAL KONTROL -->
        <div class="content" id="form-jadwal">

            <div class="form-heading">

                <div class="form-heading-icon">
                    <i class="bi bi-calendar-check-fill"></i>
                </div>

                <div>
                    <h3>Tambah Jadwal Kontrol</h3>
                    <p>Atur jadwal kontrol ulang untuk pasien hewan.</p>
                </div>

            </div>

            <hr style="border-color: #eadbc5; margin-bottom: 25px;">

            <form method="POST">

                <div class="form-group">

                    <label>Pilih Pasien Pemeriksaan</label>

                    <select name="id_pemeriksaan" class="form-select" required>

                        <option value="">-- Pilih Pasien --</option>

                        <?php while ($data = mysqli_fetch_assoc($query_pemeriksaan)) { ?>

                            <option value="<?php echo $data['id_pemeriksaan']; ?>">
                                <?php echo htmlspecialchars($data['nama_hewan']); ?>
                                -
                                <?php echo htmlspecialchars($data['nama_pemilik']); ?>
                                (<?php echo htmlspecialchars($data['tanggal_pemeriksaan']); ?>)
                            </option>

                        <?php } ?>

                    </select>

                </div>

                <div class="form-group">

                    <label>Tanggal Kontrol</label>

                    <input
                        type="date"
                        name="tanggal_kontrol"
                        class="form-control"
                        min="<?php echo date('Y-m-d'); ?>"
                        required
                    >

                </div>

                <div class="form-group">

                    <label>Jam Kontrol</label>

                    <input
                        type="time"
                        name="jam_kontrol"
                        class="form-control"
                        required
                    >

                </div>

                <div class="form-group">

                    <label>Keterangan Kontrol</label>

                    <textarea
                        name="keterangan"
                        class="form-control"
                        placeholder="Contoh: Kontrol ulang setelah pemberian obat..."
                    ></textarea>

                </div>

                <div class="form-actions">

                    <button
                        type="submit"
                        name="simpan_jadwal"
                        class="btn btn-petcare"
                    >
                        <i class="bi bi-calendar-plus"></i>
                        Simpan Jadwal Kontrol
                    </button>

                </div>

            </form>

        </div>

        <!-- TABEL JADWAL KONTROL -->
        <div class="content">

            <div class="content-header">
                <h3>
                    <i class="bi bi-calendar-week"></i>
                    Daftar Jadwal Kontrol
                </h3>
            </div>

            <div class="table-wrapper">
                <div class="table-responsive">

                    <table class="table table-hover">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Hewan</th>
                                <th>Nama Pemilik</th>
                                <th>Tanggal Kontrol</th>
                                <th>Jam Kontrol</th>
                                <th>Keterangan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php
                            $no_jadwal = 1;

                            if (mysqli_num_rows($query_jadwal) > 0) {
                                while ($jadwal = mysqli_fetch_assoc($query_jadwal)) {
                            ?>

                                <tr>
                                    <td><?php echo $no_jadwal++; ?></td>

                                    <td>
                                        <strong>
                                            <?php echo htmlspecialchars($jadwal['nama_hewan']); ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($jadwal['nama_pemilik']); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($jadwal['tanggal_kontrol']); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($jadwal['jam_kontrol']); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($jadwal['keterangan'] ?? '-'); ?>
                                    </td>
                                   <td>
                                        <?php
                                        $status = strtolower($jadwal['status'] ?? 'menunggu');
                                        $class_status = 'status-menunggu';

                                        if ($status == 'selesai') {
                                            $class_status = 'status-selesai';
                                        } elseif ($status == 'dibatalkan') {
                                            $class_status = 'status-dibatalkan';
                                        } elseif ($status == 'terlewat') {
                                            $class_status = 'status-terlewat';
                                        }
                                        ?>

                                        <span class="status-badge <?= $status ?>">
                                            <?= htmlspecialchars(ucfirst($status)) ?>
                                        </span>
                                    </td>
                                    <td class="aksi">
                                        <form method="POST" class="form-aksi-jadwal">
                                            <input type="hidden" name="id_jadwal"
                                                value="<?= $jadwal['id_jadwal']; ?>">

                                            <input type="hidden" name="status_baru" value="">

                                            <button type="submit" name="ubah_status_jadwal"
                                                    value="1" class="btn-jadwal selesai"
                                                    onclick="this.form.status_baru.value='Selesai'">
                                                Selesai
                                            </button>

                                            <button type="submit" name="ubah_status_jadwal"
                                                    value="1" class="btn-jadwal terlewat"
                                                    onclick="this.form.status_baru.value='Terlewat'">
                                                Terlewat
                                            </button>

                                            <button type="submit" name="ubah_status_jadwal"
                                                    value="1" class="btn-jadwal batal"
                                                    onclick="this.form.status_baru.value='Dibatalkan'">
                                                Batalkan
                                            </button>
                                        </form>
                                    </td>
                                    </tr>

                            <?php
                                }
                            } else {
                            ?>

                                <tr>
                                    <td colspan="6" class="kosong">
                                        <i class="bi bi-calendar-x"></i>
                                        Belum ada jadwal kontrol.
                                    </td>
                                </tr>

                            <?php } ?>

                        </tbody>

                    </table>

                </div>
            </div>

        </div>

        <!-- FOOTER -->
        <footer class="footer">
            <p>
                PetCare Extanamora Clinic.
            </p>
        </footer>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
