<?php
include "database.php";

$query = "SELECT id, jenis FROM jenis";
$result = $conn->query($query);

// Simpan hasil dalam array
$kategori_data = [];
while ($row = $result->fetch_assoc()) {
    $kategori_data[] = $row;
}

?>