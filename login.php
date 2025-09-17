<?php
session_start();
include 'database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = md5($_POST['password']); // Mengenkripsi password dengan MD5

    // Cek username dan password di database
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
		$row=mysqli_fetch_assoc($result);
        $_SESSION['username'] = $username;
		$_SESSION['full_name'] = $row['full_name'];
		$_SESSION['akses'] = $row['akses'];
		$_SESSION['idname'] = $row['id'];
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'failed', 'message' => 'Username atau password salah!']);
    }

    $stmt->close();
    $conn->close();
}
?>
