<?php
session_start();
include 'database.php'; // Koneksi ke database

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $nama_barang = $_POST['nama_barang'];
    $expired = $_POST['expired'];
    $harga_jual = $_POST['harga_jual'];

    // Jika gambar diupload, lakukan update gambar
    if ($_FILES['gambar_barang']['name']) {
        $target_dir = "gambar/";
        $nama_file_gambar = "gambar_" . str_replace(' ', '_', strtolower($nama_barang)) . ".jpg";
        $target_file = $target_dir . $nama_file_gambar;
        move_uploaded_file($_FILES["gambar_barang"]["tmp_name"], $target_file);
        $gambar_path = $nama_file_gambar;
        
        // Update dengan gambar
        $query = "UPDATE barang SET nama_barang='$nama_barang', expired='$expired', harga_jual='$harga_jual', gambar='$gambar_path' WHERE id='$id'";
    } else {
        // Update tanpa gambar
        $query = "UPDATE barang SET nama_barang='$nama_barang', expired='$expired', harga_jual='$harga_jual' WHERE id='$id'";
    }

    if (mysqli_query($conn, $query)) {
        $_SESSION['status'] = 'success';
    } else {
        $_SESSION['status'] = 'error';
    }
	header("Location: index.php?page=barang");
}
?>