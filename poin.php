<?php
include "database.php";
$idName = $_SESSION['idname'];
$query = "	
	SELECT b.harga_jual
    FROM penjualan1 p
    JOIN barang b ON p.barang_id = b.id 
	JOIN users u ON p.customer_id = u.id
	WHERE u.id = $idName
";

$result = $conn->query($query);
$total_pembelian = 0;

// Loop melalui hasil query dan hitung total harga barang
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $total_pembelian += $row['harga_jual'];
    }
}
$total_pembelian = $total_pembelian / 10000;
$query = "SELECT sum(poin) as total FROM satuan WHERE id_name = ".$idName ;
$result = $conn->query($query);
if ($result->num_rows > 0) {
	while($row = $result->fetch_assoc()) {
		$total_pembelian -= $row['total'];
	}
}
;
?>

<div class="hrtext">
  <div class="hrbefore">
    <hr>
  </div>
  <div class="hrcontent">
    <h2>&nbsp;PROMO&nbsp;</h2>
  </div>
  <div class="hrafter">
    <hr>
  </div>
</div>

<?php
// Ambil data barang dari tabel
$sql = "SELECT id, nama_barang, harga_jual, gambar FROM barang WHERE jenis_barang = -2";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    echo "<div style='display: flex; flex-wrap: wrap;'>";
    
    // Looping data barang
    while($row = $result->fetch_assoc()) {
		$harga_awal = $row['harga_jual'] * 2;
        echo "<div style='border: 1px solid #ddd; margin: 10px; padding: 10px; width: 200px; text-align: center;'>";
        echo "<img src='gambar/" . $row['gambar'] . "' alt='" . $row['nama_barang'] . "' style='width: 100%; height: auto;'>";
        echo "<h3>" . $row['nama_barang'] . "</h3>";
		echo "Rp.<s style='color:red'>" . number_format($harga_awal, 0, ',', '.') . "</s>";
        echo "<h2><b>Rp." . number_format($row['harga_jual'], 0, ',', '.') . "</b></h2>";
        echo "</div>";
    }
    
    echo "</div>";
} else {
    echo "Tidak ada PROMO saat ini.";
}
?>
<hr>
<div class="hrtext">
  <div class="hrbefore">
    <hr>
  </div>
  <div class="hrcontent">
    <h2>&nbsp;POINT SHOP&nbsp;</h2>
  </div>
  <div class="hrafter">
    <hr>
  </div>
</div>
<p> Tukarkan Point Anda di sini </p>
<p> Point Saat ini : <?php echo (int)$total_pembelian; ?></p>

<?php
// Ambil data barang dari tabel
$sql = "SELECT id, nama_barang, harga_jual, gambar FROM barang WHERE jenis_barang = -1";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<div style='display: flex; flex-wrap: wrap;'>";
    // Looping data barang
    while($row = $result->fetch_assoc()) {
        echo "<div style='border: 1px solid #ddd; margin: 10px; padding: 10px; width: 200px; text-align: center;'>";
        echo "<img src='gambar/" . $row['gambar'] . "' alt='" . $row['nama_barang'] . "' style='width: 100%; height: auto;'>";
        echo "<h3>" . $row['nama_barang'] . "</h3>";
        echo "<p>" . number_format($row['harga_jual'], 0, ',', '.') . " point</p>";
		$query = "SELECT pin FROM satuan WHERE id_barang = " .$row['id']. " AND id_name = " .$idName. " AND stat=1";
		$resul = $conn->query($query);
		if ($resul->num_rows > 0){
			while($row = $resul->fetch_assoc()) {
				echo "<button style='cursor: not-allowed; background-color: #e7e7e7; color:black;'>Pesan</button>";
				echo "<p> PIN : <b>" . $row['pin'] . "</b></p>";
			}
		} else if ((int)$total_pembelian >= $row['harga_jual']){
?>
			<button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal" 
                                data-id="<?php echo $row['id']; ?>" 
                                data-poin="<?php echo $row['harga_jual']; ?>" 
                                data-name="<?php echo $idName; ?>"
                                data-barang="<?php echo $row['nama_barang']; ?>"
								>
                                Klaim
                       </button>				
<?php
		} else {
			echo "<button style='cursor: not-allowed; background-color: #e7e7e7; color:black;'>Pesan</button>";
		}
        echo "</div>";
    }
    
    echo "</div>";
} else {
    echo "Tidak ada barang ditemukan.";
}

$conn->close();
?>

    <!-- Modal Edit -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="process_klaim.php" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editModalLabel">Klaim Produk</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id" id="editId" readonly>
                        <input type="hidden" name="name" id="editName" required>
                        <input type="hidden" name="poin" id="editPoin" required>
                        <input type="text" name="barang" id="editBarang" readonly required>
						<p>Apakah Anda ingin mengklaim produk ini?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Klaim Sekarang</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
	
	
	<script src="bootstrap.bundle.min.js"></script>
	
	<script>
	const editModal = document.getElementById('editModal');
    editModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-id');
        const name = button.getAttribute('data-name');
        const poin = button.getAttribute('data-poin');
        const barang = button.getAttribute('data-barang');

        const modalTitle = editModal.querySelector('.modal-title');
        const modalId = editModal.querySelector('#editId');
        const modalName = editModal.querySelector('#editName');
        const modalPoin = editModal.querySelector('#editPoin');
        const modalBarang = editModal.querySelector('#editBarang');

        modalId.value = id;
        modalName.value = name;
        modalPoin.value = poin;
        modalBarang.value = barang;
    });
	</script>