<?php
include "koneksimysql.php";

$kategori_result = mysqli_query($conn, "SELECT * FROM kategori");

$success = '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $id_kategori = mysqli_real_escape_string($conn, $_POST['id_kategori']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $harga = mysqli_real_escape_string($conn, $_POST['harga']);
    $stok = mysqli_real_escape_string($conn, $_POST['stok']);
    $berat = mysqli_real_escape_string($conn, $_POST['berat']);

    $gambar = $_FILES['gambar']['name'];
    $tmp_name = $_FILES['gambar']['tmp_name'];

    if (!empty($gambar)) {
        $unique_name = uniqid() . "_" . basename($gambar);
        $upload_path = "gambar/" . $unique_name;

        if (move_uploaded_file($tmp_name, $upload_path)) {
            $gambar = $unique_name;
        } else {
            $error = "Upload gambar gagal.";
        }
    } else {
        $gambar = "default.png";
    }

    if (empty($error)) {
        $sql = "INSERT INTO produk (nama_produk, id_kategori, deskripsi, stok, harga, berat, gambar)
                VALUES ('$nama', '$id_kategori', '$deskripsi', '$stok', '$harga', '$berat', '$gambar')";

        if (mysqli_query($conn, $sql)) {
            $success = "Produk berhasil ditambahkan!";
        } else {
            $error = "Gagal menambahkan produk: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f0f2f5;
            padding: 40px;
        }

        .container {
            max-width: 500px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        input[type="text"],
        input[type="number"],
        input[type="file"],
        select,
        textarea {
            width: 100%;
            padding: 12px;
            margin: 10px 0 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #4CAF50;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        button:hover {
            background-color: #45a049;
        }

        .message {
            text-align: center;
            margin-top: 20px;
            font-weight: bold;
        }

        .success {
            color: #2e7d32;
        }

        .error {
            color: #d32f2f;
        }

        .tambah-kategori {
            text-align: right;
            margin-top: -10px;
            margin-bottom: 20px;
        }

        .tambah-kategori a {
            background-color: #2196F3;
            color: white;
            padding: 6px 12px;
            font-size: 13px;
            border-radius: 6px;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.3s;
        }

        .tambah-kategori a:hover {
            background-color: #1976D2;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Tambah Produk</h2>
        <form method="POST" enctype="multipart/form-data">
            <label>Nama Produk:</label>
            <input type="text" name="nama_produk" required>

            <label>Kategori:</label>
            <select name="id_kategori" required>
                <option value="">-- Pilih Kategori --</option>
                <?php while ($row = mysqli_fetch_assoc($kategori_result)): ?>
                    <option value="<?= $row['id'] ?>"><?= $row['nama_kategori'] ?></option>
                <?php endwhile; ?>
            </select>

            <div class="tambah-kategori">
                <a href="tambah_kategori.php">+ Tambah Kategori Baru</a>
            </div>

            <label>Deskripsi:</label>
            <textarea name="deskripsi" rows="4" required></textarea>

            <label>Harga:</label>
            <input type="number" name="harga" required>

            <label>Stok:</label>
            <input type="number" name="stok" required>

            <label>Berat (gram):</label>
            <input type="number" name="berat" required>

            <label>Gambar Produk:</label>
            <input type="file" name="gambar">

            <button type="submit">Simpan</button>
        </form>

        <?php if (!empty($success)) echo "<div class='message success'>$success</div>"; ?>
        <?php if (!empty($error)) echo "<div class='message error'>$error</div>"; ?>
    </div>

</body>

</html>
