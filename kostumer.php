<?php
include 'database.php';

// Mendapatkan data dari database
$sql = "SELECT * FROM users ORDER BY id DESC;";
$result = $conn->query($sql);
$sesi = "satuan";
unset($_SESSION['sesi']);
$_SESSION['sesi'] = $sesi;
?>
<div class="hrtext">
  <div class="hrbefore">
    <hr>
  </div>
  <div class="hrcontent">
    <h2>&nbsp;DATA PELANGGAN&nbsp;</h2>
  </div>
  <div class="hrafter">
    <hr>
  </div>
</div>

	<div>
        <input type="text" id="searchInput" class="form-control" placeholder="Cari berdasarkan Nama" onkeyup="filterTable()">
    </div>
	<hr>
        <!-- Tabel Data -->
        <table class="table table-bordered" id="transaksiTable">
            <thead class="table-dark">
                <tr>
                    <th>id</th>
                    <th>Nama</th>
					<th>user</th>
					<th>Hak</th>
					<th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="barangTableBody">
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['full_name']; ?></td>
						<td><?php echo $row['username']; ?></td>
						
						<?php if($row['akses'] == 1){
							$akses = "Admin";
						} else {
							$akses = "User";
						};
						?>
                        <td><?php echo $akses ?></td>
						<td><?php echo $row['status']; ?></td>
                        <td>
                            <!-- Tombol Edit -->
                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal" 
                                data-id="<?php echo $row['id']; ?>" 
                                data-name="<?php echo $row['full_name']; ?>"
								data-user="<?php echo $row['username']; ?>">
                                Edit
                            </button>

                            <!-- Tombol Hapus -->
                            <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal" 
                                data-id="<?php echo $row['id']; ?>">
                                Hapus
                            </button>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
	
    <!-- Modal Edit -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="process_update.php" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editModalLabel">Edit Data</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="text" name="id" id="editId" readonly>
                        <div>
                            <input type="text" class="form-control" id="editName" name="name" required>
                        </div>
						<div>
                            <input type="text" class="form-control" id="editUser" name="user" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Lakukan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Hapus -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="process_delete.php" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteModalLabel">Konfirmasi Hapus</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id" id="deleteId">
                        <p>Apakah Anda yakin ingin menghapus data ini?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="bootstrap.bundle.min.js"></script>

    <!-- Script untuk mengisi modal edit dan hapus -->
    <script>
    const editModal = document.getElementById('editModal');
    editModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-id');
        const name = button.getAttribute('data-name');
		const user = button.getAttribute('data-user');

        const modalTitle = editModal.querySelector('.modal-title');
        const modalId = editModal.querySelector('#editId');
        const modalName = editModal.querySelector('#editName');
		const modalUser = editModal.querySelector('#editUser');

        modalId.value = id;
        modalName.value = name;
		modalUser.value = user;
    });

    const deleteModal = document.getElementById('deleteModal');
    deleteModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-id');
        
        const modalId = deleteModal.querySelector('#deleteId');
        modalId.value = id;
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
        var idCostumerCell = rows[i].getElementsByTagName("td")[1];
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