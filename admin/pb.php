<?php
session_start(); // Pastikan session dimulai di sini
require_once 'includes/header.php';
require_once 'includes/navbar.php';
require_once 'includes/topbar.php';

require_once "includes/db.php";

if ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'user') {
  header("Location: index.php");
  exit;
}

// Cek apakah username ada di session
if (!isset($_SESSION['username'])) {
  die("Username tidak ditemukan dalam session.");
}

// Check database connection
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Script untuk menampilkan modal jika data berhasil ditambahkan
if (isset($_SESSION['success'])): ?>
<script>
$(document).ready(function() {
  $('#successModal').modal('show');
});
</script>
<?php unset($_SESSION['success']); // Menghapus session setelah ditampilkan ?>
<?php endif; ?>

<div class="card-body">
  <h1 class="h3 mb-0 text-gray-800">
    Pasang Baru
  </h1>

  <div class="table-responsive mt-3">
    <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
      <thead>
        <tr>
          <th>No</th>
          <th>Pelaksana</th>
          <th>Nama Pelanggan</th>
          <th>ID Pelanggan</th>
          <th>Tanggal</th>
          <th>Pekerjaan</th>
          <?php if ($_SESSION['role'] === "admin"){ ?>
          <th>Edit</th>
          <th>Delete</th>
          <?php } ?>
        </tr>
      </thead>
      <tbody>
        <?php
        $username = $_SESSION['username'];
        $role = $_SESSION['role'];

        // Query sesuai role
        if ($role === 'user') {
            // Jika role = user, filter berdasarkan username
            $query = "SELECT tbl_laporan.*, tbl_upload.nama AS upload_nama, tbl_upload.pk_diterima, tbl_upload.idpel, tbl_petugas.nama AS petugas_nama
                      FROM tbl_laporan
                      JOIN tbl_upload ON tbl_laporan.upload_id = tbl_upload.id
                      JOIN tbl_petugas ON tbl_laporan.petugas_id = tbl_petugas.id
                      WHERE tbl_upload.pelaksana = '$username'";
        } else {
            // Jika role = admin, tampilkan semua data
            $query = "SELECT tbl_laporan.*, tbl_upload.nama AS upload_nama, tbl_upload.pk_diterima,tbl_upload.idpel ,tbl_petugas.nama AS petugas_nama
                      FROM tbl_laporan
                      JOIN tbl_upload ON tbl_laporan.upload_id = tbl_upload.id
                      JOIN tbl_petugas ON tbl_laporan.petugas_id = tbl_petugas.id";
        }

        $query_run = mysqli_query($con, $query);

        if (mysqli_num_rows($query_run) > 0) {
            $no = 1; // Inisialisasi variabel no
            foreach ($query_run as $row) { ?>
        <tr>
          <td><?= $no++; ?></td> <!-- Menampilkan nomor dan menambahkan 1 -->
          <td><?= htmlspecialchars($row['petugas_nama']); ?></td>
          <td><?= htmlspecialchars($row['pelaksana']); ?></td>
          <td><?= htmlspecialchars($row['idpel']); ?></td>
          <td><?= htmlspecialchars($row['pk_diterima']); ?></td>
          <td><?= htmlspecialchars($row['pekerjaan']); ?></td>
          <?php if ($role === 'admin') { ?>
          <td>
            <form action="code.php" method="POST">
              <input type="hidden" name="edit_admin_id" value="<?= htmlspecialchars($row['id']); ?>">
              <button type="submit" name="edit_admin" class="btn btn-success btn-sm">Edit</button>
            </form>
          </td>
          <td>
            <form action="code.php" method="POST">
              <input type="hidden" name="delete_admin_id" value="<?= htmlspecialchars($row['id']); ?>">
              <button type="submit" name="delete_admin" class="btn btn-danger btn-sm">Delete</button>
            </form>
          </td>
          <?php } ?>
        </tr>
        <?php }
          } else {
              echo "<tr><td colspan='7' class='text-center'>No Record Found</td></tr>";
          }
        ?>
      </tbody>
    </table>
  </div>
</div>

<?php 
include('includes/scripts.php');
include('includes/footer.php'); 
?>
