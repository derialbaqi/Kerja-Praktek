<?php
session_start();
include "database.php";

$idName = $_POST['idName'];
$akses = $_POST['akses'];

// Ambil data rentang tanggal dari POST
$tanggalMulai = $_POST['tanggal_mulai'];
$tanggalAkhir = $_POST['tanggal_akhir'];

// Query untuk mengambil data penjualan dan barang berdasarkan rentang tanggal
if ($akses == 1){
$query = "	
	SELECT p.customer_id, u.full_name, p.transaksi, p.tanggal, b.nama_barang AS nama_barang, b.harga_jual
    FROM penjualan1 p
    JOIN barang b ON p.barang_id = b.id 
	JOIN users u ON p.customer_id = u.id
	WHERE p.tanggal BETWEEN '$tanggalMulai' AND '$tanggalAkhir'
    ORDER BY p.idjual desc
";
} else {
	$query = "	
	SELECT p.customer_id, u.full_name, p.transaksi, p.tanggal, b.nama_barang AS nama_barang, b.harga_jual
    FROM penjualan1 p
    JOIN barang b ON p.barang_id = b.id 
	JOIN users u ON p.customer_id = u.id
	WHERE u.id = $idName 
	AND p.tanggal BETWEEN '$tanggalMulai' AND '$tanggalAkhir'
    ORDER BY p.idjual desc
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

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Transaksi</title>
    <link href="bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div>
    <h2>Transaksi dari <?php echo $tanggalMulai; ?> s.d. <?php echo $tanggalAkhir; ?></h2>

    <!-- Tabel Laporan -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID Costumer</th>
                <th>Nomor Transaksi</th>
                <th>Barang dan Harga</th>
                <th>Total Harga</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data as $row): ?>
                <tr>
                    <!-- Kolom ID Costumer -->
                    <td><?php echo $row['nama']; ?></td>
                    
                    <!-- Kolom Nomor Transaksi -->
                    <td><?php echo $row['tanggal']; ?></td>
                    
                    <!-- Kolom Barang dan Harga -->
                    <td>
                        <ul>
                            <?php foreach ($row['items'] as $item): ?>
                                <li><?php echo $item['nama_barang']; ?> - Rp <?php echo number_format($item['harga'], 2, ',', '.'); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </td>
                    
                    <!-- Kolom Total Harga -->
                    <td>Rp <?php echo number_format($row['total_harga'], 2, ',', '.'); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Bootstrap JS -->
<script src="bootstrap.bundle.min.js"></script>
</body>
</html>
