
<?php
session_start();
// Cek apakah admin sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
include 'config/database.php';
// Mengambil data pasien untuk pilihan hewan
$query_pasien = mysqli_query($conn, "SELECT * FROM pets ORDER BY nama_hewan ASC");
$error = "";
// Proses menyimpan pemeriksaan
if (isset($_POST['simpan'])) {
    $id_pet = $_POST['id_pet'];
    $tanggal = $_POST['tanggal_pemeriksaan'];
    $keluhan = $_POST['keluhan'];
    $diagnosis = $_POST['diagnosis'];
    $tindakan = $_POST['tindakan'];
    // Data jadwal kontrol (opsional)
    $tanggal_kontrol = $_POST['tanggal_kontrol'] ?? '';
    $jam_kontrol = $_POST['jam_kontrol'] ?? '';
    $keterangan = $_POST['keterangan'] ?? '';
    // Jika salah satu jadwal diisi, keduanya wajib diisi
    if (
        (!empty($tanggal_kontrol) && empty($jam_kontrol)) ||
        (empty($tanggal_kontrol) && !empty($jam_kontrol))
    ) {
        $error = "Tanggal dan jam kontrol harus diisi bersamaan!";
    } else {
        // Memulai transaksi database
        mysqli_begin_transaction($conn);
        try {
            // Menyimpan data pemeriksaan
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
            if (!mysqli_stmt_execute($stmt)) {
                throw new Exception("Gagal menyimpan pemeriksaan.");
            }
            // Mengambil ID pemeriksaan yang baru saja dibuat
            $id_pemeriksaan = mysqli_insert_id($conn);
            // Jika jadwal kontrol diisi, simpan ke appointments
            if (!empty($tanggal_kontrol) && !empty($jam_kontrol)) {
                $stmt_jadwal = mysqli_prepare($conn, "
                    INSERT INTO appointments
                    (id_pemeriksaan, tanggal_kontrol, jam_kontrol, keterangan)
                    VALUES (?, ?, ?, ?)
                ");
                mysqli_stmt_bind_param(
                    $stmt_jadwal,
                    "isss",
                    $id_pemeriksaan,
                    $tanggal_kontrol,
                    $jam_kontrol,
                    $keterangan
                );
                if (!mysqli_stmt_execute($stmt_jadwal)) {
                    throw new Exception("Gagal menyimpan jadwal kontrol.");
                }
            }
            // Menyimpan seluruh perubahan
            mysqli_commit($conn);
            echo "<script>
                alert('Data pemeriksaan berhasil ditambahkan!');
                window.location='pemeriksaan.php';
            </script>";
            exit;
        } catch (Exception $e) {
            // Membatalkan seluruh perubahan jika terjadi kesalahan
            mysqli_rollback($conn);
            $error = $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pemeriksaan - PetCare</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7f4;
            margin: 0;
            padding: 30px;
            color: #34443b;
        }
        .container {
            max-width: 650px;
            margin: 20px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        }
        h2 {
            color: #456b55;
            margin-top: 0;
        }
        .form-group {
            margin-bottom: 18px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }
        input, select, textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        textarea {
            resize: vertical;
            min-height: 90px;
        }
        /* Bagian jadwal kontrol */
        .jadwal-section {
            background: #f4f7f4;
            padding: 20px;
            border-radius: 10px;
            margin-top: 25px;
            margin-bottom: 20px;
            border: 1px solid #dce6de;
        }
        .jadwal-section h3 {
            color: #456b55;
            margin-top: 0;
            margin-bottom: 8px;
        }
        .info-opsional {
            color: #777;
            font-size: 13px;
            margin-bottom: 18px;
        }
        .btn {
            padding: 11px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
        }
        .btn-simpan {
            background: #5b8068;
            color: white;
        }
        .btn-kembali {
            background: #ddd;
            color: #333;
            margin-left: 5px;
        }
        .btn:hover {
            opacity: 0.85;
        }
        .error {
            background: #ffe5e5;
            color: #b42318;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 18px;
            font-size: 14px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Tambah Pemeriksaan</h2>
    <p>Silakan isi data pemeriksaan hewan.</p>
    <?php if (!empty($error)) { ?>
        <div class="error">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php } ?>
    <form method="POST">
        <div class="form-group">
            <label>Nama Hewan</label>
            <select name="id_pet" required>
                <option value="">-- Pilih Hewan --</option>
                <?php while ($pasien = mysqli_fetch_assoc($query_pasien)) { ?>
                    <option value="<?php echo $pasien['id_pet']; ?>"
                        <?php echo (isset($_POST['id_pet']) && $_POST['id_pet'] == $pasien['id_pet']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($pasien['nama_hewan']); ?>
                        - <?php echo htmlspecialchars($pasien['nama_pemilik']); ?>
                    </option>
                <?php } ?>
            </select>
        </div>
        <div class="form-group">
            <label>Tanggal Pemeriksaan</label>
            <input type="date"
                   name="tanggal_pemeriksaan"
                   value="<?php echo htmlspecialchars($_POST['tanggal_pemeriksaan'] ?? date('Y-m-d')); ?>"
                   required>
        </div>
        <div class="form-group">
            <label>Keluhan</label>
            <textarea name="keluhan"
                      placeholder="Masukkan keluhan hewan..."
                      required><?php echo htmlspecialchars($_POST['keluhan'] ?? ''); ?></textarea>
        </div>
        <div class="form-group">
            <label>Diagnosis</label>
            <textarea name="diagnosis"
                      placeholder="Masukkan hasil diagnosis..."
                      required><?php echo htmlspecialchars($_POST['diagnosis'] ?? ''); ?></textarea>
        </div>
        <div class="form-group">
            <label>Tindakan</label>
            <textarea name="tindakan"
                      placeholder="Masukkan tindakan yang diberikan..."
                      required><?php echo htmlspecialchars($_POST['tindakan'] ?? ''); ?></textarea>
        </div>
        <!-- Jadwal Kontrol Opsional -->
        <div class="jadwal-section">
            <h2>Jadwal Kontrol Berikutnya</h2>
            <p>Bagian ini opsional. Isi jika hewan perlu melakukan kontrol ulang.</p>
            <div class="form-group">
                <label>Tanggal Kontrol</label>
                <input type="date"
                       name="tanggal_kontrol"
                       value="<?php echo htmlspecialchars($_POST['tanggal_kontrol'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label>Jam Kontrol</label>
                <input type="time"
                       name="jam_kontrol"
                       value="<?php echo htmlspecialchars($_POST['jam_kontrol'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label>Keterangan Kontrol</label>
                <textarea name="keterangan"
                          placeholder="Contoh: Kontrol ulang setelah pemberian obat..."><?php echo htmlspecialchars($_POST['keterangan'] ?? ''); ?></textarea>
            </div>
        </div>
        <button type="submit" name="simpan" class="btn btn-simpan">
            Simpan Pemeriksaan
        </button>
        <a href="pemeriksaan.php" class="btn btn-kembali">
            Kembali
        </a>
    </form>
</div>
</body>
</html>
