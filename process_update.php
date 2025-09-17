<?php
session_start();
include 'database.php';
$sesi = $_SESSION['sesi'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $name = $_POST['name'];

    // Update data di database
    $sql = "UPDATE ".$sesi." SET ".$sesi." = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $name, $id);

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

