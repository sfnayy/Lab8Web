<?php
include("koneksi.php");

// Ambil ID
$id = $_GET['id'];

// Ambil data barang berdasarkan ID
$sql = "SELECT * FROM data_barang WHERE id_barang = $id";
$result = mysqli_query($conn, $sql);
$data = mysqli_fetch_assoc($result);

// Jika tombol submit ditekan
if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $harga_jual = $_POST['harga_jual'];
    $harga_beli = $_POST['harga_beli'];
    $stok = $_POST['stok'];

    $gambar_lama = $data['gambar'];
    $gambar_baru = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    // Jika upload gambar baru
    if (!empty($gambar_baru)) {
        $upload_dir = "gambar/";
        move_uploaded_file($tmp, $upload_dir . $gambar_baru);
        $gambar = $gambar_baru;
    } else {
        // Kalau ga upload, pake gambar lama
        $gambar = $gambar_lama;
    }

    // Update data
    $update = "UPDATE data_barang SET 
        nama='$nama',
        kategori='$kategori',
        harga_jual='$harga_jual',
        harga_beli='$harga_beli',
        stok='$stok',
        gambar='$gambar'
        WHERE id_barang='$id'";

    mysqli_query($conn, $update);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Ubah Barang</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: #f5f5f5;
        margin: 0;
        padding: 0;
    }
    .container {
        width: 500px;
        background: #fff;
        margin: 40px auto;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }
    h1 {
        text-align: center;
        font-size: 24px;
        margin-bottom: 20px;
    }
    .input {
        margin-bottom: 15px;
    }
    .input label {
        display: block;
        margin-bottom: 6px;
        font-size: 14px;
        font-weight: bold;
    }
    .input input, 
    .input select {
        width: 100%;
        padding: 10px 12px;
        font-size: 14px;
        border: 1px solid #ccc;
        border-radius: 6px;
        outline: none;
    }
    .input input:focus,
    .input select:focus {
        border-color: #4a8cff;
    }
    img.preview {
        width: 120px;
        margin-top: 8px;
        border-radius: 6px;
    }
    .submit {
        text-align: center;
        margin-top: 20px;
    }
    .submit input {
        padding: 12px 25px;
        border: none;
        background: #4a8cff;
        color: white;
        font-size: 15px;
        border-radius: 6px;
        cursor: pointer;
    }
    .submit input:hover {
        background: #3a73d8;
    }
    .back {
        display: block;
        text-align: center;
        margin-top: 15px;
        text-decoration: none;
        color: #555;
        font-size: 14px;
    }
    .back:hover { color: #000; }
</style>
</head>
<body>

<div class="container">
    <h1>Ubah Barang</h1>

    <form method="post" action="" enctype="multipart/form-data">

        <div class="input">
            <label>Nama Barang</label>
            <input type="text" name="nama" value="<?= $data['nama']; ?>" required>
        </div>

        <div class="input">
            <label>Kategori</label>
            <select name="kategori" required>
                <option value="Komputer" <?= $data['kategori']=='Komputer' ? 'selected':''; ?>>Komputer</option>
                <option value="Elektronik" <?= $data['kategori']=='Elektronik' ? 'selected':''; ?>>Elektronik</option>
                <option value="Handphone" <?= $data['kategori']=='Handphone' ? 'selected':''; ?>>Handphone</option>
            </select>
        </div>

        <div class="input">
            <label>Harga Jual</label>
            <input type="number" name="harga_jual" value="<?= $data['harga_jual']; ?>" required>
        </div>

        <div class="input">
            <label>Harga Beli</label>
            <input type="number" name="harga_beli" value="<?= $data['harga_beli']; ?>" required>
        </div>

        <div class="input">
            <label>Stok</label>
            <input type="number" name="stok" value="<?= $data['stok']; ?>" required>
        </div>

        <div class="input">
            <label>Gambar</label>
            <input type="file" name="gambar">
            <br>
            <img src="gambar/<?= $data['gambar']; ?>" class="preview">
        </div>

        <div class="submit">
            <input type="submit" name="submit" value="Update">
        </div>

    </form>

    <a href="index.php" class="back">← Kembali</a>
</div>

</body>
</html>
