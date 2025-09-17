<?php
session_start();
include 'database.php';
$sesi = $_SESSION['sesi'];
$pesan = "menghapus data";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];

    // Hapus data dari database
    $sql = "DELETE FROM ".$sesi." WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
    	$_SESSION['status'] = 'success';
    } else {
        $_SESSION['status'] = 'error';
    }

    $stmt->close();
    $conn->close();
	header("Location: index.php?page=$sesi");
    exit();
}
?>