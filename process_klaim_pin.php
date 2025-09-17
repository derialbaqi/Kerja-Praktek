<?php
session_start();
include 'database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];

    // Update data di database
    $sql = "UPDATE satuan SET pin=0, stat=0 WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $id);

    if ($stmt->execute()) {
		$_SESSION['status'] = 'success';
    } else {
        $_SESSION['status'] = 'error';
    }
	
    $stmt->close();
    $conn->close();
	header("Location: index.php?page=satuan");
    exit();
}
?>

