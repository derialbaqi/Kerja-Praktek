<?php
session_start();
include 'database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // klaim data
	$id = $_POST['id'];
	$name = $_POST['name'];
	$poin = $_POST['poin'];
	$pin = rand(10000, 99000);
	echo $pin;
	$stat = 1;
    $sql = "INSERT INTO satuan (id_name, id_barang, poin, pin, stat) VALUES (?,?,?,?,?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isiss", $name, $id, $poin, $pin, $stat);

    if ($stmt->execute()) {
    	$_SESSION['status'] = 'success';
    } else {
        $_SESSION['status'] = 'error';
    }

    $stmt->close();
    $conn->close();
	header("Location: index.php?page=poin");
    exit();
}
?>
