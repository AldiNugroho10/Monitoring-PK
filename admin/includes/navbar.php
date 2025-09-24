<?php
// Koneksi database
include_once 'db.php';


// Query untuk menghitung jumlah data dengan status 'pembawaan'
$query_pembawaan = "SELECT COUNT(*) as total FROM tbl_upload WHERE status = 'pembawaan'";
$result_pembawaan = mysqli_query($con, $query_pembawaan);
$row_pembawaan = mysqli_fetch_assoc($result_pembawaan);
$total_data_pembawaan = $row_pembawaan['total'];

// Query untuk menghitung jumlah data dengan status 'realisasi'
$query_realisasi = "SELECT COUNT(*) as total FROM tbl_upload WHERE status = 'realisasi'";
$result_realisasi = mysqli_query($con, $query_realisasi);
$row_realisasi = mysqli_fetch_assoc($result_realisasi);
$total_data_realisasi = $row_realisasi['total'];
?>
<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

  <!-- Sidebar - Brand -->
  <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
    <div class="sidebar-brand-text mx-3">Monitor Ekspedisi</div>
  </a>

  <!-- Divider -->
  <hr class="sidebar-divider my-0">

  <!-- Nav Item - Dashboard -->
  <li class="nav-item" id="dashboard-item">
    <a class="nav-link" href="index.php">
      <i class="fas fa-fw fa-tachometer-alt"></i>
      <span>Dashboard</span>
    </a>
  </li>

  <!-- Divider -->
  <hr class="sidebar-divider">

  <!-- Heading -->
  <div class="sidebar-heading">Interface</div>

  <!-- Nav Item - Kategori Tiket -->
  <li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUtilities" aria-expanded="true"
      aria-controls="collapseUtilities">
      <i class="fas fa-fw fa-wrench"></i>
      <span>Pekerjaan</span>
    </a>
    <div id="collapseUtilities" class="collapse" aria-labelledby="headingUtilities" data-parent="#accordionSidebar">
      <div class="bg-white py-2 collapse-inner rounded">
        <h6 class="collapse-header">Jenis Pekerjaan:</h6>
        <a class="collapse-item" href="../admin/pb.php">Pasang Baru</a>
        <a class="collapse-item" href="../admin/rubahdaya.php">Rubah Daya</a>
        <a class="collapse-item" href="../admin/gkm.php">Ganti KWH Meter</a>
      </div>
    </div>
    <a class="nav-link collapsed" href="../admin/petugas.php">
      <i class="fas fa-fw fa-wrench"></i>
      <span>Daftar Petugas</span>
    </a>
  </li>

  <!-- Divider -->
  <hr class="sidebar-divider">

  <!-- Heading -->
  <div class="sidebar-heading">Tugas</div>

  <!-- Nav Item - Pembeli -->
  <!-- Nav Item - Penugasan PK -->
  <li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages" aria-expanded="true"
      aria-controls="collapsePages">
      <i class="fas fa-fw fa-folder"></i>
      <span>Penugasan PK</span>
    </a>
    <div id="collapsePages" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
      <div class="bg-white py-2 collapse-inner rounded">
        <h6 class="collapse-header">Penugasan:</h6>
        <a class="collapse-item" href="../admin/pembawaan.php">
          <i class="fas fa-exclamation-triangle" style="color: red;"></i>
          Realisasi PK (<?php echo $total_data_pembawaan; ?>)
        </a>
        <!-- <a class="collapse-item" href="../admin/realisasi.php">
          <i class="fas fa-exclamation-triangle" style="color: red;"></i>
          Realisasi PK (<?php echo $total_data_realisasi; ?>)
        </a> -->
        <a class="collapse-item" href="riwayat.php">Riwayat Pengerjaan PK</a>
      </div>
    </div>
  </li>

  <!-- Nav Item - Rekap PK -->
  <li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseRekap" aria-expanded="true"
      aria-controls="collapseRekap">
      <i class="fas fa-fw fa-folder"></i>
      <span>Rekap PK</span>
    </a>
    <div id="collapseRekap" class="collapse" aria-labelledby="headingRekap" data-parent="#accordionSidebar">
      <div class="bg-white py-2 collapse-inner rounded">
        <h6 class="collapse-header">Rekap PK:</h6>
        <a class="collapse-item" href="../admin/keseluruhan.php">
          Rekap PK Keseluruhan
        </a>
        <!-- <a class="collapse-item" href="../admin/rekap.php">
          Rekap PK Petugas
        </a> -->
      </div>
    </div>
  </li>

  <!-- Divider -->
  <hr class="sidebar-divider">


  <!-- Sidebar Toggler -->
  <div class="text-center d-none d-md-inline">
    <button class="rounded-circle border-0" id="sidebarToggle"></button>
  </div>

</ul>

<!-- JavaScript to set active class -->
<script>
// Get current page
var currentPage = window.location.pathname.split("/").pop();

// Set active class to the corresponding menu item
switch (currentPage) {
  case 'index.php':
    document.getElementById('dashboard-item').classList.add('active');
    break;
  case 'kelola_tiket.php':
    document.getElementById('kategori-tiket-item').classList.add('active');
    break;
  case 'daftar_pembeli.php':
    document.getElementById('daftar-pembeli-item').classList.add('active');
    break;
  case 'rekap_penjualan.php':
    document.getElementById('rekap-penjualan-item').classList.add('active');
    break;
  default:
    // Optionally, you can add logic for other pages
    break;
}

// Optionally, for additional control, you can add click event listeners
document.querySelectorAll('.nav-item').forEach(function(item) {
  item.addEventListener('click', function() {
    // Remove 'active' class from all items
    document.querySelectorAll('.nav-item').forEach(function(navItem) {
      navItem.classList.remove('active');
    });
    // Add 'active' class to the clicked item
    this.classList.add('active');
  });
});
</script>