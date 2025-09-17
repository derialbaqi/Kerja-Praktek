<?php
include 'database.php';
$sesi = "satuan";
unset($_SESSION['sesi']);
$_SESSION['sesi'] = $sesi;

// Mendapatkan data dari database
	$sql = "SELECT s.id, u.full_name, b.nama_barang, s.pin, s.stat
		FROM satuan s
		JOIN barang b ON s.id_barang = b.id 
		JOIN users u ON s.id_name = u.id
		ORDER BY s.id desc
		";
$result = $conn->query($sql);
?>
<div class="hrtext">
  <div class="hrbefore">
    <hr>
  </div>
  <div class="hrcontent">
    <h2>&nbsp;PIN SHOP&nbsp;</h2>
  </div>
  <div class="hrafter">
    <hr>
  </div>
</div>
		<div>
		<input type="text" id="searchInput" class="form-control" placeholder="Cari PIN" onkeyup="filterTable()">
		</div>
        <!-- Tabel Data -->
        <table class="table table-bordered" id="transaksiTable">
            <thead class="table-dark">
                <tr>
                    <th>id</th>
                    <th>Pelanggan</th>
                    <th>Produk</th>
					<th>PIN</th>
					<th>Aksi</th>
                </tr>
            </thead>
            <tbody id="barangTableBody">
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['full_name']; ?></td>
						<td><?php echo $row['nama_barang']; ?></td>
						<?php 
						if ($row['stat'] == 1){
						?>
						<td><?php echo $row['pin']; ?></td>
                        <td>
							<button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal" 
                                data-id="<?php echo $row['id']; ?>"
                                data-pin="<?php echo $row['pin']; ?>"
								>
                                Konfirmasi
                            </button>
						</td>
						<?php
						} else { ?>
							<td>-</td>
							<td><?php echo "Telah diklaim"; ?></td>
							
						<?php }
                        ?>    
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
		
    <!-- Modal Hapus -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="process_klaim_pin.php" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteModalLabel">Konfirmasi Terima Klaim</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id" id="deleteId">
						<label for="pin" class="form-label">PIN : 
                        <input style="border:0;outline:0;"type="text" name="pin" id="deletePin" readonly required></label>
                        <p>Apakah Anda yakin ingin menerima klaim ini?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning">PIN diterima</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="bootstrap.bundle.min.js"></script>

    <!-- Script untuk mengisi modal edit dan hapus -->
    <script>
    const deleteModal = document.getElementById('deleteModal');
    deleteModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-id');
        const pin = button.getAttribute('data-pin');
        
        const modalId = deleteModal.querySelector('#deleteId');
        const modalPin = deleteModal.querySelector('#deletePin');
        modalId.value = id;
        modalPin.value = pin;
    });
    </script>
	
	<script>
function filterTable() {
    // Ambil input pencarian
    var input = document.getElementById("searchInput");
    var filter = input.value.toLowerCase();
    
    // Ambil tabel dan baris
    var table = document.getElementById("transaksiTable");
    var rows = table.getElementsByTagName("tr");

    // Loop melalui semua baris, sembunyikan yang tidak cocok dengan pencarian
    for (var i = 1; i < rows.length; i++) {
        var idCostumerCell = rows[i].getElementsByTagName("td")[3];
        if (idCostumerCell) {
            var idCostumerText = idCostumerCell.textContent || idCostumerCell.innerText;
            if (idCostumerText.toLowerCase().indexOf(filter) > -1) {
                rows[i].style.display = "";
            } else {
                rows[i].style.display = "none";
            }
        }
    }
}
</script>