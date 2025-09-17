<?php
session_start();
include 'database.php';
$sesi = $_SESSION['sesi'];
$aa = $_POST['aa'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	$isian = "'','$aa'";
	$query1 = "ALTER TABLE ".$sesi." AUTO_INCREMENT = 1";
    $query2 = "INSERT INTO ".$sesi." VALUES ($isian)";
	
    if (mysqli_query($conn, $query1) && mysqli_query($conn, $query2)){	
		$_SESSION['status'] = 'success';
    } else {
        $_SESSION['status'] = 'error';
    }
	
	header("Location: index.php?page=$sesi");
    exit();
}
?>
