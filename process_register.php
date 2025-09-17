<?php
include 'database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $full_name = $_POST['full_name'];
    $username = $_POST['username'];
    $password = md5($_POST['password']); // Mengenkripsi password menggunakan MD5

    // Query untuk menyimpan data ke database
    $sql = "INSERT INTO users (full_name, username, password) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $full_name, $username, $password);

    if ($stmt->execute()) {
        echo "<script>alert('Registrasi berhasil!'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Username sudah ada atau terjadi kesalahan.'); window.location.href='index.php';</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
