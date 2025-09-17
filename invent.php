<?php
include "database.php";
?>

<p>PILIH KATEGORI</p>
<select class="form-select" id="kategoriSelect">
        <option value="" selected disabled>Pilih Kategori</option>
        <?php
        // Mengambil data kategori dari database
        $kategori_query = "SELECT id, jenis FROM jenis WHERE id > 0";
        $kategori_result = $conn->query($kategori_query);
        while ($row = $kategori_result->fetch_assoc()) {
            echo '<option value="' . $row['id'] . '">' . $row['jenis'] .'</option>';
        }
        ?>
</select>
<?php
	$sql = "SELECT nama_barang, harga_jual, gambar
	FROM barang WHERE jenis_barang > 0 
	ORDER BY id desc LIMIT 6";

$result = $conn->query($sql);
echo "<div class='row mt-4' id='galeriBarang'>";
if ($result->num_rows > 0) {
    echo "<div style='display: flex; flex-wrap: wrap;'>";
    
    // Looping data barang
    while($row = $result->fetch_assoc()) {
        echo "<div style='border: 1px solid #ddd; margin: 10px; padding: 10px; width: 250px; text-align: center;'>";
        echo "<img src='gambar/" . $row['gambar'] . "' alt='" . $row['nama_barang'] . "' style='width: 100%; height: auto;'>";
        echo "<h3>" . $row['nama_barang'] . "</h3>";
        echo "<p>Rp." . number_format($row['harga_jual'], 0, ',', '.') . "</p>";
        echo "</div>";
    }
    
    echo "</div>";
} else {
    echo "Tidak ada barang ditemukan.";
}
echo "</div>";
?>

<div class="row mt-4" id="galeriBarang"></div>

<script src="bootstrap.bundle.min.js"></script>

<script>
    $(document).ready(function() {
        // Saat kategori dipilih, lakukan AJAX untuk mengambil barang berdasarkan kategori
        $('#kategoriSelect').on('change', function() {
            var kategoriID = $(this).val();

            // Kirim request AJAX untuk mendapatkan barang berdasarkan kategori
            $.ajax({
                url: 'get_barang_by_kategori.php',
                type: 'POST',
                data: { id_kategori: kategoriID },
                success: function(response) {
                    $('#galeriBarang').html(response); // Tampilkan barang dalam galeri
                },
                error: function() {
                    alert('Gagal mengambil data barang.');
                }
            });
        });
    });
</script>