<?php
include("koneksi.php");

// Pastikan ID ada
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Ambil data untuk hapus gambar juga
    $query = "SELECT gambar FROM data_barang WHERE id_barang = $id";
    $result = mysqli_query($conn, $query);
    $data = mysqli_fetch_assoc($result);
    $gambar = $data['gambar'];

    // Hapus data dari database
    $sql = "DELETE FROM data_barang WHERE id_barang = $id";
    mysqli_query($conn, $sql);

    // Hapus file gambar kalau ada
    if (!empty($gambar) && file_exists("gambar/" . $gambar)) {
        unlink("gambar/" . $gambar);
    }
}

// Balik ke halaman utama
header("Location: index.php");
exit;
