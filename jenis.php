<?php
include 'database.php';

// Mendapatkan data dari database
$sql = "SELECT * FROM jenis ORDER BY id DESC;";
$result = $conn->query($sql);
$sesi = "jenis";
unset($_SESSION['sesi']);
$_SESSION['sesi'] = $sesi;
?>
<div class="hrtext">
  <div class="hrbefore">
    <hr>
  </div>
  <div class="hrcontent">
    <h2>&nbsp;JENIS BARANG&nbsp;</h2>
  </div>
  <div class="hrafter">
    <hr>
  </div>
</div>
		<!-- Tombol Tambah Jenis Barang -->
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahBarangModal">
        Tambah Jenis Barang
		</button>
		
        <hr>
		<div class="input-group mb-3">
            <input type="text" class="form-control" id="search" placeholder="Cari di sini">
            <button class="btn btn-primary" id="btnCari" type="button">Cari</button>
        </div>
        <!-- Tabel Data -->
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>id</th>
                    <th>jenis</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="barangTableBody">
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['jenis']; ?></td>
                        <td>
                            <!-- Tombol Edit -->
                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal" 
                                data-id="<?php echo $row['id']; ?>" 
                                data-name="<?php echo $row['jenis']; ?>">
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

	<!-- Modal Tambah -->
	<div class="modal fade" id="tambahBarangModal" tabindex="-1" aria-labelledby="tambahBarangLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="tambahBarangLabel">Tambah Barang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Form untuk input nama barang dan kode barang -->
                    <form action="process_add.php" method="POST" id="tambahBarangForm">
                        <div class="mb-3">
                            <label for="namaBarang" class="form-label">Nama Barang</label>
                            <input type="text" class="form-control" id="namaBarang" name="aa" required>
                        </div>
                        <!--
						<div class="mb-3">
                            <label for="kodeBarang" class="form-label">Kode Barang</label>
                            <input type="text" class="form-control" id="kodeBarang" name="bb" required>
                        </div>
						-->
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" form="tambahBarangForm">Simpan</button>
                </div>
            </div>
        </div>
    </div>
	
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
                        <div class="mb-3">
                            <label for="editName" class="form-label">satuan</label>
                            <input type="text" class="form-control" id="editName" name="name" required>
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
	
	<!-- Script untuk pencarian -->
	<script>
        $(document).ready(function() {
            // Fungsi untuk memulai pencarian saat tombol Cari diklik
            $('#btnCari').click(function() {
                var searchQuery = $('#search').val(); // Ambil nilai dari input pencarian
                
                // Kirim permintaan AJAX menggunakan POST
                $.ajax({
                    url: 'search_barang.php',
                    type: 'POST',
                    data: { search: searchQuery },
                    success: function(data) {
                        // Menampilkan hasil pencarian pada tabel
                        $('#barangTableBody').html(data);
                    }
                });
            });

            // Fungsi pencarian otomatis ketika pengguna mengetik (tanpa menekan tombol cari)
            $('#search').on('keyup', function() {
                var searchQuery = $(this).val();

                // Kirim permintaan AJAX saat mengetik menggunakan POST
                $.ajax({
                    url: 'search_barang.php',
                    type: 'POST',
                    data: { search: searchQuery },
                    success: function(data) {
                        $('#barangTableBody').html(data);
                    }
                });
            });
        });
    </script>

    <!-- Script untuk mengisi modal edit dan hapus -->
    <script>
    const editModal = document.getElementById('editModal');
    editModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-id');
        const name = button.getAttribute('data-name');

        const modalTitle = editModal.querySelector('.modal-title');
        const modalId = editModal.querySelector('#editId');
        const modalName = editModal.querySelector('#editName');

        modalId.value = id;
        modalName.value = name;
    });

    const deleteModal = document.getElementById('deleteModal');
    deleteModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-id');
        
        const modalId = deleteModal.querySelector('#deleteId');
        modalId.value = id;
    });
    </script>