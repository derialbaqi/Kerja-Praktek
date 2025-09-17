<?php
if ($status == 'success') {
    echo "
    <div class='modal fade' id='successModal' tabindex='-1' aria-labelledby='successModalLabel' aria-hidden='true'>
        <div class='modal-dialog'>
            <div class='modal-content'>
                <div class='modal-header'>
                    <h5 class='modal-title text-success' id='successModalLabel'>Berhasil!</h5>
                </div>
                <div class='modal-body'>
                    Data berhasil di eksekusi.
                </div>
            </div>
        </div>
    </div>
    <script>
        var successModal = new bootstrap.Modal(document.getElementById('successModal'));
        successModal.show();
        // Modal otomatis ditutup setelah 1 detik
        setTimeout(function() {
            successModal.hide();
        }, 1000);
    </script>
    ";
} elseif ($status == 'error') {
    echo "
    <div class='modal fade' id='failModal' tabindex='-1' aria-labelledby='failModalLabel' aria-hidden='true'>
        <div class='modal-dialog'>
            <div class='modal-content'>
                <div class='modal-header'>
                    <h5 class='modal-title text-danger' id='failModalLabel'>Gagal!</h5>
                </div>
                <div class='modal-body'>
                    Terjadi kesalahan saat melakukan eksekusi data.
                </div>
            </div>
        </div>
    </div>
    <script>
        var failModal = new bootstrap.Modal(document.getElementById('failModal'));
        failModal.show();
        // Modal otomatis ditutup setelah 1 detik
        setTimeout(function() {
            failModal.hide();
        }, 1000);
    </script>
    ";
} else {
	
};
?>