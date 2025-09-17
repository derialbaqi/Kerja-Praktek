<?php
include 'kategori.php';
$sesi = "satuan";
unset($_SESSION['sesi']);
$_SESSION['sesi'] = $sesi;
?>
	<style>
        .img-thumbnail-1 {
            width: 50px;
            height: 30px;
        }
		.img-thumbnail-2 {
            width: 400px;
            height: 250px;
        }
    </style>
<div class="hrtext">
  <div class="hrbefore">
    <hr>
  </div>
  <div class="hrcontent">
    <h2>Penyimpanan Barang</h2>
  </div>
  <div class="hrafter">
    <hr>
  </div>
</div>
<div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahBarangModal">
        Tambah Barang
    </button>

    <!-- Modal -->
    <div class="modal fade" id="tambahBarangModal" tabindex="-1" aria-labelledby="tambahBarangModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="barang_simpan.php" method="POST" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title" id="tambahBarangModalLabel">Tambah Barang</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
						<div class="mb-3">
                            <input type="text" class="form-control" id="kodeBarang" name="kode_barang" placeholder="Masukkan kode barang"required>
                        </div>
                        <div class="mb-3">
                            <input type="text" class="form-control" id="namaBarang" name="nama_barang" placeholder="Masukkan nama barang"required>
                        </div>
						<div class="mb-3">
                            <select class="form-select" id="jenis_barang" name="jenis_barang" required>
								<option value="" disabled selected>Pilih Kategori</option>
								<?php
								// Tampilkan data kategori dalam combobox
								foreach ($kategori_data as $kategori) {
								echo "<option value='{$kategori['id']}'>{$kategori['jenis']}</option>";
								}
								?>
							</select>
                        </div>
						<div class="mb-3">
                            <input type="text" class="form-control" id="satuanBarang" name="satuan" placeholder="Masukkan satuan barang"required>
                        </div>
                        <div class="mb-3">
                            <label for="tanggalBeli" class="form-label">Kadaluarsa</label>
                            <input type="date" class="form-control" id="expire" name="expire" placeholder="Masukkan tanggal Kadaluarsa" required>
                        </div>
                        <div class="mb-3">
                            <input type="number" class="form-control" id="hargaJual" name="harga_jual" placeholder="Harga Jual" required>
                        </div>
                        <div class="mb-3">
                            <label for="gambarBarang" class="form-label">Gambar Barang</label>
                            <input type="file" class="form-control" id="gambarBarang" name="gambar_barang" accept="image/*" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<br>
<div>
      <input type="text" id="searchInput" class="form-control" placeholder="Cari berdasarkan barang" onkeyup="filterTable()">
    </div>

<div>
    <hr>
    <table class="table table-bordered" id="transaksiTable">
        <thead>
            <tr>
                <th>Nama Barang</th>
                <th>Kadaluarsa</th>
                <th>Harga Jual</th>
                <th>Gambar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT * FROM barang ORDER BY id desc";
            $result = mysqli_query($conn, $query);

            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>{$row['nama_barang']}</td>";
				$date = new DateTime($row['expired']);
				$date2 = new DateTime();
				if ($date > $date2){
					echo "<td>" . $date->format('d-m-Y') . "</td>"; 
				} else {
					echo "<td style='color:red;'>Kadaluarsa</td>";
				} 
				
                echo "<td>Rp. {$row['harga_jual']}</td>";
                echo "<td><img src='./gambar/{$row['gambar']}' class='img-thumbnail-1'></td>";
                echo "<td>
                    <button class='btn btn-info btn-sm' data-bs-toggle='modal' data-bs-target='#detailModal' 
                        data-id='{$row['id']}'
                        data-kode='{$row['kode_barang']}'
                        data-nama='{$row['nama_barang']}'
                        data-jenis='{$row['jenis_barang']}'
                        data-satuan='{$row['satuan']}'
                        data-harga='{$row['harga_jual']}'
                        data-expired='{$row['expired']}'
                        data-gambar='./gambar/{$row['gambar']}'>Detail</button>
                    <button class='btn btn-primary btn-sm' data-bs-toggle='modal' data-bs-target='#editModal' 
                        data-id='{$row['id']}'
						data-kode='{$row['kode_barang']}'
                        data-nama='{$row['nama_barang']}'
                        data-expired='{$row['expired']}'
                        data-harga='{$row['harga_jual']}'
                        data-gambar='./gambar/{$row['gambar']}'>Edit</button>
                    <button class='btn btn-danger btn-sm' data-bs-toggle='modal' data-bs-target='#hapusModal' 
                        data-id='{$row['id']}'>Hapus</button>
                </td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<!-- Modal Detail -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="detailModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailModalLabel">Detail Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <ul class="list-group">
                    <li class="list-group-item"><strong>ID:</strong> <span id="detail-id"></span></li>
                    <li class="list-group-item"><strong>Kode Barang:</strong> <span id="detail-kode"></span></li>
                    <li class="list-group-item"><strong>Nama Barang:</strong> <span id="detail-nama"></span></li>
                    <li class="list-group-item"><strong>Jenis Barang:</strong> <span id="detail-jenis"></span></li>
                    <li class="list-group-item"><strong>Satuan:</strong> <span id="detail-satuan"></span></li>
                    <li class="list-group-item"><strong>Harga:</strong> Rp. <span id="detail-harga"></span></li>
                    <li class="list-group-item"><strong>Expired:</strong> <span id="detail-expired"></span></li>
                    <li class="list-group-item"><strong>Gambar:</strong><br>
                        <img src="" id="detail-gambar" class="img-thumbnail-2">
                    </li>
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="barang_update.php" method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Barang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit-id">
					<div class="mb-3">
                        <label for="edit-kode" class="form-label">Kode Barang</label>
                        <input type="text" class="form-control" id="edit-kode" name="kode_barang" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit-nama" class="form-label">Nama Barang</label>
                        <input type="text" class="form-control" id="edit-nama" name="nama_barang" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit-tanggal" class="form-label">Tanggal Expired</label>
                        <input type="date" class="form-control" id="edit-expired" name="expired" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit-harga" class="form-label">Harga Jual</label>
                        <input type="number" class="form-control" id="edit-harga" name="harga_jual" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit-gambar" class="form-label">Gambar Barang</label>
                        <input type="file" class="form-control" id="edit-gambar" name="gambar_barang">
                        <img src="" id="current-gambar" class="img-thumbnail-1">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Hapus -->
<div class="modal fade" id="hapusModal" tabindex="-1" aria-labelledby="hapusModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="barang_delete.php" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title" id="hapusModalLabel">Hapus Barang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="hapus-id">
                    <p>Apakah Anda yakin ingin menghapus barang ini?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Isi data modal detail
    const detailModal = document.getElementById('detailModal');
    detailModal.addEventListener('show.bs.modal', event => {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-id');
        const kode = button.getAttribute('data-kode');
        const nama = button.getAttribute('data-nama');
        const jenis = button.getAttribute('data-jenis');
        const satuan = button.getAttribute('data-satuan');
        const harga = button.getAttribute('data-harga');
        const expired = button.getAttribute('data-expired');
        const gambar = button.getAttribute('data-gambar');

        document.getElementById('detail-id').textContent = id;
        document.getElementById('detail-kode').textContent = kode;
        document.getElementById('detail-nama').textContent = nama;
        document.getElementById('detail-jenis').textContent = jenis;
        document.getElementById('detail-satuan').textContent = satuan;
        document.getElementById('detail-harga').textContent = harga;
        document.getElementById('detail-expired').textContent = expired;
        document.getElementById('detail-gambar').src = gambar;
    });

    // Isi data modal edit
    const editModal = document.getElementById('editModal');
    editModal.addEventListener('show.bs.modal', event => {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-id');
		const kode = button.getAttribute('data-kode');
        const nama = button.getAttribute('data-nama');
        const expired = button.getAttribute('data-expired');
        const harga = button.getAttribute('data-harga');
        const gambar = button.getAttribute('data-gambar');

        document.getElementById('edit-id').value = id;
		document.getElementById('edit-kode').value = kode;
        document.getElementById('edit-nama').value = nama;
        document.getElementById('edit-expired').value = expired;
        document.getElementById('edit-harga').value = harga;
        document.getElementById('current-gambar').src = gambar;
    });

    // Isi data modal hapus
    const hapusModal = document.getElementById('hapusModal');
    hapusModal.addEventListener('show.bs.modal', event => {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-id');
        document.getElementById('hapus-id').value = id;
    });
</script>

<!-- Bootstrap JS -->
<script src="bootstrap.bundle.min.js"></script>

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
        var idCostumerCell = rows[i].getElementsByTagName("td")[0];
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

</body>
</html>


