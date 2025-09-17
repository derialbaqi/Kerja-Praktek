<?php
include "database.php";

$id_kategori = $_POST['id_kategori'];

// Query untuk mendapatkan barang berdasarkan kategori
$query = "SELECT barang.nama_barang, barang.harga_jual, barang.satuan, barang.gambar 
          FROM barang 
          JOIN jenis ON barang.jenis_barang = jenis.id 
          WHERE jenis.id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_kategori);
$stmt->execute();
$stmt->bind_result($nama, $harga, $satuan, $gambar);

// Buat output HTML untuk galeri barang
$output = '';
while ($stmt->fetch()) {
    $output .= '
        
		<div class="col-md-4 gallery-item">
    <div class="card mb-4 shadow-sm">
        <img src="gambar/' . $gambar . '" alt="' . $nama . '" class="img-fluid card-img-top" style="height: 200px; object-fit: cover;">
        <div class="card-body">
            <h5 class="card-title">' . $nama . '</h5>
			<p>' . $satuan . '</p>
            <p>Harga: Rp ' . number_format($harga, 2, ',', '.') . '</p>
        </div>
    </div>
</div>
    ';
}

// Jika tidak ada barang yang ditemukan
if ($output === '') {
    $output = '<p class="text-center">Barang tidak ditemukan untuk kategori ini.</p>';
}

echo $output;

$stmt->close();
?>
