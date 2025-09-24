<?php 
session_start(); 
include_once ('includes/header.php');
include_once ('includes/navbar.php');
include_once ('includes/topbar.php');
include_once ("includes/db.php");

// Check database connection
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}
if ($_SESSION['role'] == "user" || $_SESSION['role'] == "admin") {
    $username = $_SESSION['username'];

    $query = "
SELECT 
    u.*, 
    u.alamat, 
    u.pk_diterima, 
    u.pelaksana, 
    u.nama, 
    u.idpel, 
    l.pekerjaan, 
    p.alamat AS alamat_petugas, 
    p.id AS petugas_id
FROM 
    tbl_upload u
LEFT JOIN 
    tbl_rekap r ON u.id = r.id_upload
LEFT JOIN 
    tbl_laporan l ON u.id = l.upload_id
LEFT JOIN 
    tbl_petugas p ON u.petugas_id = p.id
WHERE 
    (u.pelaksana = '$username' OR u.pelaksana = 'Belum Ditugaskan' OR '{$_SESSION['role']}' = 'admin')
    AND NOT EXISTS (
        SELECT 1 
        FROM bukti_pk b 
        WHERE b.id_upload = u.id
    )
ORDER BY 
    (u.petugas_id IS NULL) DESC, 
    u.petugas_id = 0 DESC;
";



    $query_run = mysqli_query($con, $query);

    $cards = ['bg-danger' => [], 'bg-warning' => [], 'bg-primary' => []];
    while ($row = mysqli_fetch_assoc($query_run)) {
        $tanggal_pk_dt = new DateTime($row['pk_diterima']);
        $today = new DateTime();
        $cardColor = ($tanggal_pk_dt < $today) ? (($today->diff($tanggal_pk_dt)->days == 1) ? 'bg-warning' : 'bg-danger') : 'bg-primary';
        $cards[$cardColor][] = $row;
    }
}
?>
<div class="card-body">
  <h1 class="h3 mb-0 text-gray-800">Pembawaan & Realisasi PK</h1>
  <div class="container">
    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Pelanggan</th>
            <th>ID Pel</th>
            <th>Pelaksana</th>
            <th>Pekerjaan</th>
            <th>Alamat</th>
            <th>Tanggal PK</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          $no = 1;
        foreach (['bg-danger', 'bg-warning', 'bg-primary'] as $color) {
            foreach ($cards[$color] as $row) {
                $buttonText = $row['pelaksana'] === $username ? 'Kerjakan PK' : 'Ambil PK';
                $buttonClass = $row['pelaksana'] === $username ? 'btn btn-success' : 'btn btn-primary';
                $actionUrl = $row['pelaksana'] === $username ? 'kerjakan_pk.php' : 'ambil_pk.php';
                
        ?>
          <tr class="<?php echo $color; ?> text-white">
            <td><?php echo $no++; ?></td>
            <td><?php echo $row['nama']; ?></td>
            <td><?php echo $row['idpel']; ?></td>
            <td><?php echo $row['pelaksana']; ?></td>
            <td><?php echo $row['pekerjaan']; ?></td>
            <td><?php echo $row['alamat']; ?></td>
            <td><?php echo $row['pk_diterima']; ?></td>
            <td>
              <button onclick="showConfirmModal(
  '<?php echo htmlspecialchars($row['idpel'], ENT_QUOTES); ?>', 
  '<?php echo htmlspecialchars($row['id'], ENT_QUOTES); ?>', // id_upload
  '<?php echo htmlspecialchars($row['pelaksana'], ENT_QUOTES); ?>',
  '<?php echo $buttonText; ?>',
  '<?php echo $buttonClass; ?>',
  '<?php echo $actionUrl; ?>',
  '<?php echo $row['petugas_id']; ?>', // petugas_id
  '<?php echo $row['id']; ?>' // id_upload, pastikan ini ID upload
)" class="btn <?php echo $buttonClass; ?>"><?php echo $buttonText; ?></button>

            </td>
          </tr>
          <?php 
            }
        }
        ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="modal fade" id="confirmationModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Konfirmasi</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <p id="modalMessage"></p>
        <div class="form-group">
          <label for="shiftSelect">Pilih Waktu Cetak PK</label>
          <select id="shiftSelect" class="form-control">
            <option value="pagi">Pagi</option>
            <option value="sore">Sore</option>
          </select>
        </div>
        <div class="form-group">
          <label for="keterangan">Keterangan</label>
          <textarea id="keterangan" class="form-control" rows="3" placeholder="Masukkan keterangan jika ada"></textarea>
        </div>

        <div>
          <label for="imageUpload">Upload Gambar</label>
          <input type="file" id="imageUpload" class="form-control">
        </div>

        <!-- Input hidden untuk id_petugas -->
        <input type="hidden" id="idPetugas" name="id_petugas" />
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-primary" id="confirmButton">Ya, Mulai!</button>
      </div>
    </div>
  </div>
</div>


<script>
function showConfirmModal(idpel, id_upload, pelaksana, buttonText, buttonClass, actionUrl, petugasId, idUpload) {
  $('#confirmationModal').modal('show');

  // Set id_petugas ke petugas_id yang diteruskan
  $('#idPetugas').val(petugasId); // Pastikan ini berisi ID petugas yang benar

  $('#confirmButton').off('click').on('click', function() {
    console.log('Confirm button clicked!');
    const shift = $('#shiftSelect').val();
    const imageFile = $('#imageUpload')[0].files[0];
    const keterangan = $('#keterangan').val(); // Ambil keterangan
    const idPetugas = $('#idPetugas').val(); // Ambil nilai id_petugas

    // Cek ukuran file
    const maxSize = 5 * 1024 * 1024; // Maksimal 5MB
    if (imageFile && imageFile.size > maxSize) {
      alert("File terlalu besar! Maksimal ukuran file adalah 5MB.");
      return; // Hentikan proses jika file terlalu besar
    }

    // Debugging: log isi FormData dan file
    console.log('Shift:', shift);
    console.log('File name:', imageFile ? imageFile.name : 'No file');
    console.log('File size:', imageFile ? imageFile.size : 'No file');
    console.log('Keterangan:', keterangan);

    let formData = new FormData();
    formData.append('idpel', idpel);
    formData.append('id_upload', id_upload); // Menambahkan id_upload, bukan id
    formData.append('pelaksana', pelaksana);
    formData.append('id_petugas', idPetugas); // Menambahkan id_petugas yang benar
    formData.append('shift', shift);
    formData.append('keterangan', keterangan);
    if (imageFile) formData.append('image', imageFile);

    // Debugging: log isi FormData
    formData.forEach(function(value, key) {
      console.log(key + ": " + value);
    });

    $.ajax({
      url: actionUrl,
      type: 'POST',
      data: formData,
      contentType: false,
      processData: false,
      success: function(response) {
        console.log('Server response: ' + response); // Log respons server
        const json = JSON.parse(response);
        if (json.success) {
          window.location.href = json.redirectUrl;
        } else {
          alert(json.error);
        }
      },
      error: function(xhr, status, error) {
        console.log('Ajax error: ' + error); // Log error Ajax
        alert('Terjadi kesalahan!');
      }
    });
  });
}
</script>

<?php 
include('includes/scripts.php');
include('includes/footer.php'); 
?>