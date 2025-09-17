<?php
include 'database.php';
/*
echo $_SESSION['akses'];
echo $_SESSION['idname'];
*/
?>
<div class="hrtext">
  <div class="hrbefore">
    <hr>
  </div>
  <div class="hrcontent">
    <h2>&nbsp;TRANSAKSI BARANG&nbsp;</h2>
  </div>
  <div class="hrafter">
    <hr>
  </div>
</div>

<div>
	<?php
	if ($_SESSION['akses'] == 1){
	?>
		<!-- Tombol Tambah Jenis Barang -->
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahTransaksiModal">
        Tambah Transaksi
		</button>
		<button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#laporanModal">Tampilkan Laporan</button>
		</div>
		<br>
		<div>
        <input type="text" id="searchInput" class="form-control" placeholder="Cari berdasarkan Nama" onkeyup="filterTable()">
		</div>
	<?php }; ?>

    <!-- Modal untuk memilih rentang tanggal -->
    <div class="modal fade" id="laporanModal" tabindex="-1" aria-labelledby="laporanModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="laporanModalLabel">Pilih Rentang Tanggal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="laporanForm" action="tampil_laporan.php" method="POST" target="_blank">
						<div>
							<input type="hidden" id="idName" name="idName" value="<?php echo $_SESSION['idname']; ?>">
							<input type="hidden" id="akses" name="akses" value="<?php echo $_SESSION['akses']; ?>">
						</div>
                        <div class="mb-3">
                            <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                            <input type="date" id="tanggal_mulai" name="tanggal_mulai" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="tanggal_akhir" class="form-label">Tanggal Akhir</label>
                            <input type="date" id="tanggal_akhir" name="tanggal_akhir" class="form-control" required>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Lihat Laporan</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

		
		
		<!-- Modal Tambah Transaksi -->
    <div class="modal fade" id="tambahTransaksiModal" tabindex="-1" aria-labelledby="tambahTransaksiLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="tambahTransaksiLabel">Tambah Transaksi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="tambahTransaksiForm">
                        <!-- ComboBox untuk Customer -->
                        <div class="mb-3">
                            <label for="customerSelect" class="form-label">Pilih Customer</label>
                            <div class="d-flex">
                                <select class="form-select" id="customerSelect" name="customer" required>
                                    <option value="" selected disabled>Pilih Customer</option>
                                    <!-- Option akan diisi oleh PHP -->
                                    <?php
                                    
                                    // Mengambil data customer
                                    $customer_query = "SELECT id, full_name FROM users WHERE akses = 0";
                                    $customer_result = $conn->query($customer_query);
                                    while ($row = $customer_result->fetch_assoc()) {
                                        echo "<option value='{$row['id']}'>{$row['full_name']}</option>";
                                    }
                                    ?>
                                </select>
                                <input type="hidden" class="form-control ms-3" id="customerID" placeholder="ID Customer" readonly>
                            </div>
                        </div>

                        <!-- ComboBox untuk Barang -->
                        <div id="barangContainer">
                            <div class="mb-3 d-flex">
                                <select class="form-select barangSelect" name="barang[]" required>
                                    <option value="" selected disabled>Pilih Barang</option>
                                    <!-- Option akan diisi oleh PHP -->
                                    <?php
                                    // Mengambil data barang
                                    $barang_query = "SELECT id, nama_barang, satuan FROM barang";
                                    $barang_result = $conn->query($barang_query);
                                    while ($row = $barang_result->fetch_assoc()) {
                                        echo "<option value='{$row['id']}'>{$row['nama_barang']} {$row['satuan']}</option>";
                                    }
                                    ?>
                                </select>
                                <input type="text" class="form-control ms-3" placeholder="Harga Barang" readonly>
                            </div>
                        </div>

                        <!-- Tombol untuk menambah barang secara dinamis -->
                        <button type="button" class="btn btn-secondary mb-3" id="tambahBarang">Tambah Barang</button>

                        <!-- Tombol Simpan dan Batal -->
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

	<hr>
	<?php
	include 'penjualan_data.php';
	?>
	
	<table class="table table-bordered" id="transaksiTable">
        <thead>
            <tr>
                <th>Nama Pelanggan</th>
                <th>Tanggal</th>
                <th>Barang dan Harga</th>
                <th>Total Harga</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data as $row): ?>
                <tr>
                    <!-- Kolom ID Costumer -->
                    <td><?php echo $row['nama']; ?></td>
                    
                    <!-- Kolom Nomor Transaksi -->
                    <td><?php echo $row['tanggal']; ?></td>
                    
                    <!-- Kolom Barang dan Harga -->
                    <td>
                        <ul>
                            <?php foreach ($row['items'] as $item): ?>
                                <li><?php echo $item['nama_barang']; ?> - Rp <?php echo number_format($item['harga'], 2, ',', '.'); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </td>
                    
                    <!-- Kolom Total Harga -->
                    <td>Rp <?php echo number_format($row['total_harga'], 2, ',', '.'); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
	
	
    <!-- Bootstrap JS dan jQuery -->
    <script src="bootstrap.bundle.min.js"></script>

    <script>
        $(document).ready(function() {
            // Tampilkan ID customer di sebelah kanan combobox
            $('#customerSelect').on('change', function() {
                var customerID = $(this).val();
                $('#customerID').val(customerID);
            });

            // Tampilkan ID barang di sebelah kanan combobox
             // Tampilkan harga barang di sebelah kanan combobox barang
        $(document).on('change', '.barangSelect', function() {
            var barangID = $(this).val();
            var inputHarga = $(this).next('input');

            // Lakukan request AJAX untuk mengambil harga barang berdasarkan barangID
            $.ajax({
                url: 'get_harga_barang.php', // Endpoint PHP untuk mengambil harga barang
                type: 'POST',
                data: { id: barangID },
                success: function(response) {
                    // Tampilkan harga barang pada input di sebelah combo box
                    inputHarga.val(response);
                },
                error: function() {
                    alert('Gagal mengambil harga barang.');
                }
            });
        });

            // Tambah combobox barang secara dinamis
            $('#tambahBarang').on('click', function() {
                var barangSelectOptions = '<?php
                                    // Mengambil data barang
                                    $barang_result->data_seek(0);
                                    while ($row = $barang_result->fetch_assoc()) {
                                        echo '<option value="' . $row['id'] . '">' . $row['nama_barang'] . ' ' . $row['satuan'] .'</option>';
                                    }
                                    ?>';

                // Generate combobox barang baru secara dinamis
                var newBarangRow = '<div class="mb-3 d-flex barangRow">' +
                                    '<select class="form-select barangSelect" name="barang[]" required>' +
                                    '<option value="" selected disabled>Pilih Barang</option>' +
                                    barangSelectOptions +
                                    '</select>' +
                                    '<input type="text" class="form-control ms-3" placeholder="Harga Barang" readonly>' +
                                   '</div>';
                $('#barangContainer').append(newBarangRow);
            });

            // Submit form transaksi (simpan data)
            $('#tambahTransaksiForm').on('submit', function(e) {
                e.preventDefault(); // Mencegah refresh halaman
                var formData = $(this).serialize(); // Ambil semua data dari form

                // Kirim data ke PHP dengan AJAX
                $.ajax({
                    url: 'proses_tambah_transaksi.php', // File PHP untuk menyimpan transaksi
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        alert(response); // Tampilkan pesan sukses atau error
                        $('#tambahTransaksiModal').modal('hide'); // Tutup modal setelah simpan
                        location.reload(); // Refresh halaman setelah simpan (opsional)
                    }
                });
            });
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

<!-- JavaScript untuk mengatur default tanggal -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Ambil elemen input untuk tanggal mulai dan tanggal akhir
        var tanggalMulai = document.getElementById('tanggal_mulai');
        var tanggalAkhir = document.getElementById('tanggal_akhir');

        // Ambil tanggal sekarang
        var today = new Date();

        // Atur tanggal 1 pada bulan ini
        var firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
        var lastDay = new Date(today.getFullYear(), today.getMonth() + 1, 0); // Hari terakhir bulan ini

        // Format tanggal ke yyyy-mm-dd
        var firstDayFormatted = firstDay.toISOString().split('T')[0];
        var lastDayFormatted = lastDay.toISOString().split('T')[0];

        // Set nilai default untuk tanggal mulai dan tanggal akhir
        tanggalMulai.value = firstDayFormatted;
        tanggalAkhir.value = lastDayFormatted;
    });
</script>