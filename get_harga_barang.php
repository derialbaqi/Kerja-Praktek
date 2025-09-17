<?php
include 'database.php';
$barang_id = $_POST['id'];

// Query untuk mendapatkan harga barang
$query = "SELECT harga_jual FROM barang WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $barang_id);
$stmt->execute();
$stmt->bind_result($harga);
$stmt->fetch();

// Kembalikan harga sebagai response
echo $harga;

// Tutup koneksi
$stmt->close();
?>