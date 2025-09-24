<?php 
session_start(); // Pastikan session dimulai di sini
if ($_SESSION['role'] !== "admin" && $_SESSION['role'] !== "user") {
  header("Location: ../admin/auth/login.php");
  exit;
}
require_once 'includes/header.php';
require_once 'includes/navbar.php';
require_once 'includes/topbar.php';

require_once "includes/db.php";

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
    Daftar Petugas
  </h1>

  <div class="table-responsive mt-3">
    <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
      <thead>
        <tr>
          <th>No</th>
          <th>Pelaksana</th>
          <th>Alamat</th>
          <th>Kontak</th>
          <?php if ($_SESSION['role'] == 'admin') : ?> <!-- Kolom Edit dan Delete hanya untuk admin -->
          <th>Edit</th>
          <th>Delete</th>
          <?php endif; ?>
        </tr>
      </thead>
      <tbody>
        <?php
          $query = "SELECT * FROM tbl_petugas";
          $query_run = mysqli_query($con, $query);

          if (mysqli_num_rows($query_run) > 0) {
              $no = 1; // Inisialisasi variabel no
              foreach ($query_run as $row) { ?>
        <tr>
          <td><?= $no++; ?></td> <!-- Menampilkan nomor dan menambahkan 1 -->
          <td><?= htmlspecialchars($row['nama'] ?? ''); ?></td>
          <td><?= htmlspecialchars($row['alamat'] ?? ''); ?></td>
          <td><?= htmlspecialchars($row['kontak'] ?? ''); ?></td>

          <?php if ($_SESSION['role'] == 'admin') : ?> <!-- Tombol Edit dan Delete hanya untuk admin -->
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
          <?php endif; ?>
        </tr>
        <?php 
              }
          } else {
              echo "<tr><td colspan='6' class='text-center'>No Record Found</td></tr>"; // Pesan "No Record Found" jika tidak ada data sama sekali
          }
        ?>
      </tbody>
    </table>
  </div>
</div>

<?php 
require_once 'includes/scripts.php';
require_once 'includes/footer.php'; 
?>
