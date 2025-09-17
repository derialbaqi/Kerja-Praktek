<?php
include "database.php";

if ($_SESSION['akses'] == 1){
$query = "
    SELECT p.customer_id, u.full_name, p.transaksi, p.tanggal, b.nama_barang AS nama_barang, b.harga_jual
    FROM penjualan1 p
    JOIN barang b ON p.barang_id = b.id 
	JOIN users u ON p.customer_id = u.id 
    
";
} else {
	$idName = $_SESSION['idname'];
	$query = "
    SELECT p.customer_id, u.full_name, p.transaksi, p.tanggal, b.nama_barang AS nama_barang, b.harga_jual
    FROM penjualan1 p
    JOIN barang b ON p.barang_id = b.id 
	JOIN users u ON p.customer_id = u.id 
    WHERE u.id = $idName
";
}

$result = $conn->query($query);

// Variabel untuk menyimpan data gabungan
$data = [];
while ($row = $result->fetch_assoc()) {
    $id_costumer = $row['customer_id'];
    $transaksi = $row['transaksi'];
	$nama = $row['full_name'];
	$tanggal = $row['tanggal'];
    
    // Gabungkan data berdasarkan id_costumer dan transaksi
    $key = $id_costumer . '-' . $transaksi;
    if (!isset($data[$key])) {
        $data[$key] = [
			'nama' => $nama,
			'tanggal' => $tanggal,
            'customer_id' => $id_costumer,
            'transaksi' => $transaksi,
            'items' => [],
            'total_harga' => 0
        ];
    }
    
    // Tambahkan barang ke dalam array 'items'
    $data[$key]['items'][] = [
        'nama_barang' => $row['nama_barang'],
        'harga' => $row['harga_jual']
    ];
    
    // Hitung total harga
    $data[$key]['total_harga'] += $row['harga_jual'];
}

?>