
<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include 'config/database.php';

// Mengambil ID pemeriksaan
if (!isset($_GET['id'])) {
    header("Location: pemeriksaan.php");
    exit;
}

$id = (int) $_GET['id'];

// Mengambil data pemeriksaan berdasarkan ID
$query = mysqli_query($conn, "
    SELECT examinations.*, pets.nama_hewan, pets.nama_pemilik
    FROM examinations
    INNER JOIN pets ON examinations.id_pet = pets.id_pet
    WHERE examinations.id_pemeriksaan = $id
");

$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "Data pemeriksaan tidak ditemukan.";
    exit;
}

// Proses update data
if (isset($_POST['update'])) {
    $tanggal = $_POST['tanggal_pemeriksaan'];
    $keluhan = $_POST['keluhan'];
    $diagnosis = $_POST['diagnosis'];
    $tindakan = $_POST['tindakan'];

    $stmt = mysqli_prepare($conn, "
        UPDATE examinations
        SET tanggal_pemeriksaan = ?,
            keluhan = ?,
            diagnosis = ?,
            tindakan = ?
        WHERE id_pemeriksaan = ?
    ");

    mysqli_stmt_bind_param(
        $stmt,
        "ssssi",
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
        $pesan = "Gagal memperbarui data pemeriksaan.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pemeriksaan - PetCare</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f7f2;
            color: #333;
        }

        .sidebar {
            width: 230px;
            height: 100vh;
            background: #557c68;
            color: white;
            position: fixed;
            padding: 25px 18px;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 40px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 13px;
            margin-bottom: 10px;
            border-radius: 7px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #789985;
        }

        .main {
            margin-left: 230px;
            padding: 30px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #355b46;
            font-size: 25px;
        }

        .header p {
            color: #777;
            margin-top: 7px;
        }

        .admin {
            background: white;
            padding: 12px 18px;
            border-radius: 8px;
            color: #557c68;
        }

        .content {
            background: white;
            padding: 23px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            max-width: 850px;
        }

        .content h3 {
            color: #355b46;
            margin-bottom: 22px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #355b46;
            font-size: 14px;
            font-weight: bold;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }

        .form-group textarea {
            min-height: 85px;
            resize: vertical;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #557c68;
        }

        .btn {
            padding: 11px 17px;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
        }

        .btn-update {
            background: #557c68;
            color: white;
        }

        .btn-kembali {
            background: #ddd;
            color: #333;
            margin-left: 5px;
        }

        .btn-update:hover {
            background: #3f634f;
        }

        .pesan {
            color: #cf6565;
            margin-bottom: 15px;
        }

        @media (max-width: 800px) {
            .sidebar {
                width: 170px;
            }

            .main {
                margin-left: 170px;
                padding: 18px;
            }
        }

        @media (max-width: 550px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: static;
            }

            .main {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <div class="logo">🐾 PetCare</div>

        <a href="index.php">🏠 Dashboard</a>
        <a href="pasien.php">🐱 Data Pasien</a>
        <a href="pemeriksaan.php" class="active">🩺 Pemeriksaan</a>
        <a href="logout.php">🚪 Logout</a>
    </div>

    <div class="main">

        <div class="header">
            <div>
                <h1>Edit Pemeriksaan</h1>
                <p>Perbarui data riwayat pemeriksaan pasien hewan.</p>
            </div>

            <div class="admin">
                Admin: <b><?php echo htmlspecialchars($_SESSION['username']); ?></b>
            </div>
        </div>

        <div class="content">

            <h3>Form Edit Pemeriksaan</h3>

            <?php if (isset($pesan)) { ?>
                <p class="pesan"><?php echo htmlspecialchars($pesan); ?></p>
            <?php } ?>

            <form method="POST">

                <div class="form-group">
                    <label>Nama Hewan</label>
                    <input type="text"
                           value="<?php echo htmlspecialchars($data['nama_hewan'] . ' - ' . $data['nama_pemilik']); ?>"
                           readonly>
                </div>

                <div class="form-group">
                    <label>Tanggal Pemeriksaan</label>
                    <input type="date"
                           name="tanggal_pemeriksaan"
                           value="<?php echo htmlspecialchars($data['tanggal_pemeriksaan']); ?>"
                           required>
                </div>

                <div class="form-group">
                    <label>Keluhan</label>
                    <textarea name="keluhan" required><?php echo htmlspecialchars($data['keluhan']); ?></textarea>
                </div>

                <div class="form-group">
                    <label>Diagnosis</label>
                    <textarea name="diagnosis" required><?php echo htmlspecialchars($data['diagnosis']); ?></textarea>
                </div>

                <div class="form-group">
                    <label>Tindakan</label>
                    <textarea name="tindakan" required><?php echo htmlspecialchars($data['tindakan']); ?></textarea>
                </div>

                <button type="submit" name="update" class="btn btn-update">
                    Update Pemeriksaan
                </button>

                <a href="pemeriksaan.php" class="btn btn-kembali">
                    Kembali
                </a>

            </form>

        </div>

    </div>

</body>
</html>
