
<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
include 'config/database.php';
// Mengambil ID pasien dari URL
if (!isset($_GET['id'])) {
    header("Location: pasien.php");
    exit;
}
$id = (int) $_GET['id'];
// Mengambil data pasien berdasarkan ID
$query = mysqli_query($conn, "SELECT * FROM pets WHERE id_pet = $id");
$data = mysqli_fetch_assoc($query);
if (!$data) {
    echo "Data pasien tidak ditemukan.";
    exit;
}
$pesan = "";
if (isset($_POST['update'])) {
    $nama_hewan = mysqli_real_escape_string($conn, $_POST['nama_hewan']);
    $jenis_hewan = $_POST['jenis_hewan'];
    // Jika memilih Lainnya, ambil jenis hewan dari input tambahan
    if ($jenis_hewan == 'Lainnya') {
        $jenis_hewan = $_POST['jenis_hewan_lainnya'];
    }
    $jenis_hewan = mysqli_real_escape_string($conn, $jenis_hewan);
    $nama_pemilik = mysqli_real_escape_string($conn, $_POST['nama_pemilik']);
    $jenis_kelamin = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);
    $tanggal_lahir = $_POST['tanggal_lahir'];
    // Foto lama tetap digunakan jika tidak upload foto baru
    $foto = $data['foto'];
    if (!empty($_FILES['foto']['name'])) {
        $nama_foto = $_FILES['foto']['name'];
        $tmp_foto = $_FILES['foto']['tmp_name'];
        $ekstensi = strtolower(pathinfo($nama_foto, PATHINFO_EXTENSION));
        $ekstensi_diizinkan = ['jpg', 'jpeg', 'png'];
        if (!in_array($ekstensi, $ekstensi_diizinkan)) {
            $pesan = "Format foto harus JPG, JPEG, atau PNG.";
        } else {
            $foto_baru = time() . "_" . basename($nama_foto);
            if (move_uploaded_file($tmp_foto, "assets/uploads/" . $foto_baru)) {
                // Hapus foto lama jika ada
                if (!empty($data['foto']) &&
                    file_exists("assets/uploads/" . $data['foto'])) {
                    unlink("assets/uploads/" . $data['foto']);
                }
                $foto = $foto_baru;
            } else {
                $pesan = "Foto baru gagal diunggah.";
            }
        }
    }
    if ($pesan == "") {
        $query_update = mysqli_query($conn, "UPDATE pets SET
            nama_hewan = '$nama_hewan',
            jenis_hewan = '$jenis_hewan',
            nama_pemilik = '$nama_pemilik',
            jenis_kelamin = '$jenis_kelamin',
            tanggal_lahir = '$tanggal_lahir',
            foto = '$foto'
            WHERE id_pet = $id");
        if ($query_update) {
            header("Location: pasien.php");
            exit;
        } else {
            $pesan = "Data gagal diperbarui: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pasien - PetCare</title>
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
        .main {
            max-width: 800px;
            margin: 40px auto;
            padding: 25px;
        }
        h1 {
            color: #355b46;
            margin-bottom: 8px;
        }
        .deskripsi {
            color: #777;
            margin-bottom: 25px;
        }
        .form-box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: #355b46;
            font-weight: bold;
        }
        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }
        .radio-group {
            display: flex;
            gap: 25px;
        }
        .radio-group label {
            font-weight: normal;
            color: #333;
        }
        .radio-group input {
            width: auto;
            margin-right: 5px;
        }
        .foto-lama {
            width: 90px;
            height: 90px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 10px;
        }
        .pesan {
            color: #c0392b;
            margin-bottom: 15px;
        }
        .tombol {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }
        button, .kembali {
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }
        button {
            background: #557c68;
            color: white;
        }
        .kembali {
            background: #ddd;
            color: #333;
        }
    </style>
</head>
<body>
<div class="main">
    <h1>Edit Data Pasien</h1>
    <p class="deskripsi">Perbarui informasi pasien hewan PetCare.</p>
    <div class="form-box">
        <?php if ($pesan != "") { ?>
            <p class="pesan"><?php echo htmlspecialchars($pesan); ?></p>
        <?php } ?>
        <?php
        $jenis_tersedia = ['Kucing', 'Anjing', 'Kelinci'];
        $jenis_kustom = !in_array($data['jenis_hewan'], $jenis_tersedia);
        ?>
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nama Hewan</label>
                <input type="text" name="nama_hewan"
                    value="<?php echo htmlspecialchars($data['nama_hewan']); ?>"
                    required>
            </div>
            <div class="form-group">
                <label>Jenis Hewan</label>
                <select name="jenis_hewan" id="jenis_hewan" required>
                    <option value="Kucing" <?php if ($data['jenis_hewan'] == 'Kucing') echo 'selected'; ?>>Kucing</option>
                    <option value="Anjing" <?php if ($data['jenis_hewan'] == 'Anjing') echo 'selected'; ?>>Anjing</option>
                    <option value="Kelinci" <?php if ($data['jenis_hewan'] == 'Kelinci') echo 'selected'; ?>>Kelinci</option>
                    <option value="Lainnya" <?php if ($jenis_kustom) echo 'selected'; ?>>Lainnya</option>
                </select>
            </div>
            <div class="form-group" id="jenis_lainnya"
                style="<?php echo $jenis_kustom ? 'display:block;' : 'display:none;'; ?>">
                <label>Masukkan Jenis Hewan Lainnya</label>
                <input type="text" name="jenis_hewan_lainnya"
                    id="input_lainnya"
                    value="<?php echo $jenis_kustom ? htmlspecialchars($data['jenis_hewan']) : ''; ?>"
                    placeholder="Contoh: Hamster, Burung, Kura-kura"
                    <?php echo $jenis_kustom ? 'required' : ''; ?>>
            </div>
            <div class="form-group">
                <label>Nama Pemilik</label>
                <input type="text" name="nama_pemilik"
                    value="<?php echo htmlspecialchars($data['nama_pemilik']); ?>"
                    required>
            </div>
            <div class="form-group">
                <label>Jenis Kelamin</label>
                <div class="radio-group">
                    <label>
                        <input type="radio" name="jenis_kelamin"
                            value="Jantan"
                            <?php if ($data['jenis_kelamin'] == 'Jantan') echo 'checked'; ?>
                            required>
                        Jantan
                    </label>
                    <label>
                        <input type="radio" name="jenis_kelamin"
                            value="Betina"
                            <?php if ($data['jenis_kelamin'] == 'Betina') echo 'checked'; ?>>
                        Betina
                    </label>
                </div>
            </div>
            <div class="form-group">
                <label>Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir"
                    value="<?php echo htmlspecialchars($data['tanggal_lahir']); ?>">
            </div>
            <div class="form-group">
                <label>Foto Hewan Saat Ini</label><br>

                <?php if (!empty($data['foto']) &&
                    file_exists("assets/uploads/" . $data['foto'])) { ?>

                    <img src="assets/uploads/<?php echo htmlspecialchars($data['foto']); ?>"
                        class="foto-lama" alt="Foto hewan">

                <?php } else { ?>
                    <p>Belum ada foto.</p>
                <?php } ?>
                <br><br>
                <label>Ganti Foto (Opsional)</label>
                <input type="file" name="foto" accept=".jpg,.jpeg,.png">
            </div>
            <div class="tombol">
                <button type="submit" name="update">Simpan Perubahan</button>
                <a href="pasien.php" class="kembali">Kembali</a>
            </div>
        </form>
    </div>
</div>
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
