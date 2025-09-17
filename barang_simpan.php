<?php
session_start();
include 'database.php'; // Pastikan file koneksi.php sudah ada dan berisi konfigurasi koneksi database

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	$kode_barang = $_POST['kode_barang'];
    $nama_barang = $_POST['nama_barang'];
	$jenis_barang = $_POST['jenis_barang'];
	$satuan = $_POST['satuan'];
    $expired = $_POST['expire'];
    $harga_jual = $_POST['harga_jual'];
    
    // Proses upload gambar
    $target_dir = "gambar/"; // Direktori tempat gambar akan disimpan
    $nama_file_gambar = "gambar_" . str_replace(' ', '_', strtolower($nama_barang)) . ".jpg"; // Nama file yang akan disimpan
    $target_file = $target_dir . $nama_file_gambar;
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Cek apakah file gambar adalah gambar asli
    $check = getimagesize($_FILES["gambar_barang"]["tmp_name"]);
    if($check !== false) {
        $uploadOk = 1;
    } else {
        echo "File bukan gambar.";
        $uploadOk = 0;
    }

    // Batasi ukuran file gambar maksimal 2MB
    if ($_FILES["gambar_barang"]["size"] > 2000000) {
        echo "Maaf, ukuran file terlalu besar.";
        $uploadOk = 0;
    }

    // Hanya izinkan format JPG
    if($imageFileType != "jpg" && $imageFileType != "jpeg") {
        echo "Maaf, hanya file JPG yang diizinkan.";
        $uploadOk = 0;
    }

    // Jika $uploadOk = 0, artinya ada masalah
    if ($uploadOk == 0) {
        echo "Maaf, file gagal diunggah.";
    } else {
        // Jika semua pengecekan lolos, lakukan upload file
        if (move_uploaded_file($_FILES["gambar_barang"]["tmp_name"], $target_file)) {
			echo $target_file;
            // Gambar berhasil diunggah, sekarang simpan data ke database
            $gambar_path = $nama_file_gambar; // Path gambar yang disimpan di database
			
            // Simpan data ke database
            $query = "INSERT INTO barang (kode_barang, nama_barang, jenis_barang, satuan, expired, harga_jual, gambar) 
                    VALUES ('$kode_barang', '$nama_barang', '$jenis_barang', '$satuan', '$expired', '$harga_jual', '$gambar_path')";
			$query1 = "ALTER TABLE barang AUTO_INCREMENT = 1";
        if (mysqli_query($conn, $query1) && mysqli_query($conn, $query)){
        $_SESSION['status'] = 'success';
    } else {
        $_SESSION['status'] = 'error';
    }
	header("Location: index.php?page=barang");
    exit();
        }
    }
}
?>