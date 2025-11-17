<?php
include("koneksi.php");

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $harga_jual = $_POST['harga_jual'];
    $harga_beli = $_POST['harga_beli'];
    $stok = $_POST['stok'];

    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    if (!empty($gambar)) {
        $upload_dir = "gambar/";
        move_uploaded_file($tmp, $upload_dir . $gambar);
    } else {
        $gambar = "";
    }

    $sql = "INSERT INTO data_barang (nama, kategori, harga_jual, harga_beli, stok, gambar)
            VALUES ('$nama', '$kategori', '$harga_jual', '$harga_beli', '$stok', '$gambar')";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tambah Barang</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 450px;
            background: #fff;
            margin: 40px auto;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            font-size: 24px;
            margin-bottom: 25px;
        }
        .input {
            margin-bottom: 15px;
        }
        .input label {
            display: block;
            margin-bottom: 5px;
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
            background: #3b73d9;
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
        <h1>Tambah Barang</h1>
        <div class="main">
            <form method="post" action="tambah.php" enctype="multipart/form-data">
                <div class="input">
                    <label>Nama Barang</label>
                    <input type="text" name="nama" required>
                </div>

                <div class="input">
                    <label>Kategori</label>
                    <select name="kategori" required>
                        <option value="Komputer">Komputer</option>
                        <option value="Elektronik">Elektronik</option>
                        <option value="Handphone">Handphone</option>
                    </select>
                </div>

                <div class="input">
                    <label>Harga Jual</label>
                    <input type="number" name="harga_jual" required>
                </div>

                <div class="input">
                    <label>Harga Beli</label>
                    <input type="number" name="harga_beli" required>
                </div>

                <div class="input">
                    <label>Stok</label>
                    <input type="number" name="stok" required>
                </div>

                <div class="input">
                    <label>Gambar</label>
                    <input type="file" name="gambar">
                </div>

                <div class="submit">
                    <input type="submit" name="submit" value="Simpan">
                </div>
            </form>

            <a href="index.php" class="back">← Kembali</a>
        </div>
    </div>
</body>
</html>
