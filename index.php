<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.html');
    exit;
}
?>

<?php
// Mendapatkan halaman yang sedang aktif
$page = isset($_GET['page']) ? $_GET['page'] : 'admin';

// Fungsi untuk menentukan kelas aktif dan menyesuaikan gaya navbar
function setActiveClass($currentPage, $page) {
    if ($currentPage == $page) {
        return 'active';
    } else {
        return '';
    }
}

$status = '';
if (isset($_SESSION['status'])) {
    $status = $_SESSION['status'];
	unset($_SESSION['status']); // Hapus status setelah digunakan
}
unset($_SESSION['status']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Loyalty Program</title>
	<link rel="icon" type="image/x-icon" href="./gambar/favicon.png">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
	<link href="bootstrap.min.css" rel="stylesheet">
	<script src="jquery.min.js"></script>
	<script src="bootstrap.min.js"></script>

</head>
<body>


    <div class="container bgfont">
        <!-- Sidebar -->
        <div class="sidebar">
		<h1>Haloo, <?php echo $_SESSION['full_name']; ?>!</h1>
		<button class="btn btn-danger btn-sm" onclick="location.href='logout.php'">Log Out</button><hr>
			<ul>
			<?php
			if ($_SESSION['akses'] == 1) {
			?>
                <li class="<?php echo setActiveClass($page, 'admin'); ?>">
                    <a href="index.php?page=admin">Admin</a><hr>
                </li>
                <li class="<?php echo setActiveClass($page, 'barang'); ?>">
                    <a href="index.php?page=barang">Barang</a><hr>
                </li>
				<li class="<?php echo setActiveClass($page, 'jenis'); ?>">
                    <a href="index.php?page=jenis">Jenis</a><hr>
                </li>
				<li class="<?php echo setActiveClass($page, 'kostumer'); ?>">
                    <a href="index.php?page=kostumer">Kostumer</a><hr>
                </li>
				<li class="<?php echo setActiveClass($page, 'satuan'); ?>">
                    <a href="index.php?page=satuan">PinShop</a><hr>
                </li>
			<?php }; ?>
				<li class="<?php echo setActiveClass($page, 'penjualan'); ?>">
                    <a href="index.php?page=penjualan">Transaksi</a><hr>
                </li>
				<li class="<?php echo setActiveClass($page, 'invent'); ?>">
                    <a href="index.php?page=invent">Produk</a><hr>
                </li>
				<li class="<?php echo setActiveClass($page, 'poin'); ?>">
                    <a href="index.php?page=poin">POINT Shop</a>
                </li>
            </ul>
        </div>

        <!-- Konten -->
        <div class="content">
            <?php
            // Include halaman berdasarkan item navbar yang dipilih
            if ($page == 'admin') {
                include 'admin.php';
            } elseif ($page == 'barang') {
                include 'barang.php';
            } elseif ($page == 'jenis') {
                include 'jenis.php';
            } elseif ($page == 'kostumer') {
                include 'kostumer.php';
			} elseif ($page == 'satuan') {
                include 'satuan.php';
            } elseif ($page == 'penjualan') {
                include 'penjualan.php';
			} elseif ($page == 'invent') {
                include 'invent.php';
            } elseif ($page == 'poin') {
                include 'poin.php';
            }
            ?>
        </div>
    </div>

	<?php
	include "status.php";
	?>
	
 <script src="bootstrap.bundle.min.js"></script>
  <script>
  hr.myhrline{
     margin: 10px;
  }
  </script>

</body>
</html>
