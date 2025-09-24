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

// Ambil nilai filter dari form, jika ada
$tanggal_filter = isset($_POST['tanggal']) ? $_POST['tanggal'] : '';
$pekerjaan_filter = isset($_POST['pekerjaan']) ? $_POST['pekerjaan'] : '';
$petugas_filter = isset($_POST['petugas']) ? $_POST['petugas'] : '';

// Query untuk mengambil daftar pekerjaan yang tersedia
$pekerjaan_query = "SELECT DISTINCT pekerjaan FROM tbl_laporan";
$pekerjaan_result = mysqli_query($con, $pekerjaan_query);

// Query untuk mengambil daftar petugas yang tersedia
$petugas_query = "SELECT id, nama FROM tbl_petugas";
$petugas_result = mysqli_query($con, $petugas_query);

// Query utama berdasarkan role dan filter
if ($_SESSION['role'] == "user") {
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
        p.id AS petugas_id,
        b.bukti_image, 
        b.keterangan, 
        b.upload_time
    FROM 
        tbl_upload u
    LEFT JOIN 
        tbl_rekap r ON u.id = r.id_upload
    LEFT JOIN 
        tbl_laporan l ON u.id = l.upload_id
    LEFT JOIN 
        tbl_petugas p ON u.petugas_id = p.id
    INNER JOIN 
        bukti_pk b ON b.id_upload = u.id
    WHERE 
        u.pelaksana = '$username'
    ";

    if ($tanggal_filter) {
        $query .= " AND u.pk_diterima = '$tanggal_filter'";
    }
    if ($pekerjaan_filter) {
        $query .= " AND l.pekerjaan LIKE '%$pekerjaan_filter%'";
    }
    if ($petugas_filter) {
        $query .= " AND p.id = '$petugas_filter'";
    }
} elseif ($_SESSION['role'] == "admin") {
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
        p.id AS petugas_id,
        b.bukti_image, 
        b.keterangan, 
        b.upload_time
    FROM 
        tbl_upload u
    LEFT JOIN 
        tbl_rekap r ON u.id = r.id_upload
    LEFT JOIN 
        tbl_laporan l ON u.id = l.upload_id
    LEFT JOIN 
        tbl_petugas p ON u.petugas_id = p.id
    INNER JOIN 
        bukti_pk b ON b.id_upload = u.id
    ";

    if ($tanggal_filter) {
        $query .= " AND u.pk_diterima = '$tanggal_filter'";
    }
    if ($pekerjaan_filter) {
        $query .= " AND l.pekerjaan LIKE '%$pekerjaan_filter%'";
    }
    if ($petugas_filter) {
        $query .= " AND p.id = '$petugas_filter'";
    }
}

$query_run = mysqli_query($con, $query);

?>

<div class="card-body">
  <h1 class="h3 mb-0 text-gray-800">
    Riwayat Pengerjaan PK
  </h1>

  <?php if ($_SESSION['role'] === 'admin') { ?>
  <!-- Filter Form -->
  <form method="POST" class="mb-3">
    <div class="row">
      <div class="col-md-3">
        <input type="date" name="tanggal" class="form-control" value="<?php echo $tanggal_filter; ?>" placeholder="Filter Tanggal PK">
      </div>
      <div class="col-md-3">
        <select name="pekerjaan" class="form-control">
          <option value="">-- Pilih Pekerjaan --</option>
          <?php 
          // Menampilkan daftar pekerjaan yang tersedia
          while ($pekerjaan_row = mysqli_fetch_assoc($pekerjaan_result)) {
              $selected = ($pekerjaan_row['pekerjaan'] == $pekerjaan_filter) ? 'selected' : '';
              echo "<option value='" . htmlspecialchars($pekerjaan_row['pekerjaan']) . "' $selected>" . htmlspecialchars($pekerjaan_row['pekerjaan']) . "</option>";
          }
          ?>
        </select>
      </div>
      <div class="col-md-3">
        <select name="petugas" class="form-control">
          <option value="">-- Pilih Petugas --</option>
          <?php 
          // Menampilkan daftar petugas yang tersedia
          while ($petugas_row = mysqli_fetch_assoc($petugas_result)) {
              $selected = ($petugas_row['id'] == $petugas_filter) ? 'selected' : '';
              echo "<option value='" . htmlspecialchars($petugas_row['id']) . "' $selected>" . htmlspecialchars($petugas_row['nama']) . "</option>";
          }
          ?>
        </select>
      </div>
      <div class="col-md-3 text-right mt-2">
        <button type="submit" class="btn btn-primary">Filter</button>
      </div>
    </div>
  </form>
  <?php } ?>

  <div class="table-responsive mt-3">
    <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
      <thead>
        <tr>
          <th>No</th>
          <th>Pelaksana</th>
          <th>IDPEL</th>
          <th>Nama Pelanggan</th>
          <th>Alamat</th>
          <th>Tanggal</th>
          <th>Pekerjaan</th>
          <th>Keterangan</th>
          <th>Dokumentasi</th>
          <?php if ($_SESSION['role'] === "admin"){ ?>
          <th>Edit</th>
          <th>Delete</th>
          <?php } ?>
        </tr>
      </thead>
      <tbody>
        <?php
if (mysqli_num_rows($query_run) > 0) {
  $no = 1;
  foreach ($query_run as $row) { ?>
    <tr>
      <td><?= $no++; ?></td>
      <td><?= htmlspecialchars($row['pelaksana']); ?></td>
      <td><?= htmlspecialchars($row['idpel']); ?></td>
      <td><?= htmlspecialchars($row['nama']); ?></td>
      <td><?= htmlspecialchars($row['alamat']); ?></td>
      <td><?= htmlspecialchars($row['pk_diterima']); ?></td>
      <td><?= htmlspecialchars($row['pekerjaan']); ?></td>
      <td><?= htmlspecialchars($row['keterangan']); ?></td>
      <td>
        <?php if (!empty($row['bukti_image'])) { ?>
        <img src="uploads/<?= htmlspecialchars($row['bukti_image']); ?>"
          style="max-width: 100px; max-height: 100px;">
        <?php } else { ?>
        Tidak ada gambar
        <?php } ?>
      </td>
      <?php if ($_SESSION['role'] === 'admin') { ?>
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
  echo "<tr><td colspan='11' class='text-center'>No Record Found</td></tr>";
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
