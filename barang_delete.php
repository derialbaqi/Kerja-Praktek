<?php
session_start();
include 'database.php'; // Koneksi ke database

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];

    $query = "DELETE FROM barang WHERE id='$id'";
    if (mysqli_query($conn, $query)) {
        $_SESSION['status'] = 'success';
    } else {
        $_SESSION['status'] = 'error';
    }
	header("Location: index.php?page=barang");
    exit();
}
?>