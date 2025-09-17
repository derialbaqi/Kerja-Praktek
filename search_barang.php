<?php
session_start();
include 'database.php';

// Mendapatkan kata kunci pencarian dari permintaan GET
$search = isset($_POST['search']) ? $_POST['search'] : '';

$sesi = $_SESSION['sesi'];
// Query pencarian di database
$sql = "SELECT * FROM $sesi WHERE $sesi LIKE '%$search%' ORDER BY id DESC;";
$result = $conn->query($sql);

// Jika ada data yang cocok, tampilkan hasil pencarian dalam bentuk HTML tabel
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row[$sesi]; ?></td>
			<td>
		<button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal" 
                                data-id="<?php echo $row['id']; ?>" 
                                data-name="<?php echo $row[$sesi]; ?>">
                                Edit
                            </button>
		<button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal" 
                                data-id="<?php echo $row['id']; ?>">
                                Hapus
                            </button>
		
        </td>
		</tr>;
	<?php
    }
} else {
    echo "<tr><td colspan='5'>Tidak ada hasil yang ditemukan.</td></tr>";
}

$conn->close();
?>