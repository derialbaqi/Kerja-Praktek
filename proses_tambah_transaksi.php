<?php
// Koneksi database
include "database.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $customer_id = $_POST['customer']; // Mendapatkan ID customer
    $barang_ids = $_POST['barang']; // Mendapatkan ID barang (array)

    // Validasi input
    if (empty($customer_id) || empty($barang_ids)) {
        echo "Data customer atau barang tidak boleh kosong.";
        exit();
    }

    // Mendapatkan nomor transaksi terbaru
    $query = "SELECT MAX(transaksi) AS last_trans FROM penjualan1 WHERE customer_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $transaksi_nomor = $row['last_trans'] ? $row['last_trans'] + 1 : 1;
	if (empty($row['last_trans'])){
		$transaksi_nomor = 1;
	}

    // Mendapatkan tanggal hari ini
    $tanggal = date("Y-m-d");

    // Loop untuk menyimpan setiap barang yang dibeli
    foreach ($barang_ids as $barang_id) {
        $query = "INSERT INTO penjualan1 (transaksi, tanggal, customer_id, barang_id, status) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $status = 'Sukses'; // Set status default
        $stmt->bind_param("isiss", $transaksi_nomor, $tanggal, $customer_id, $barang_id, $status);
        $stmt->execute();
    }

    echo "Transaksi berhasil disimpan!";
}

$conn->close();
?>