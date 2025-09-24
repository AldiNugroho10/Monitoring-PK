<?php 
session_start();
if ($_SESSION['role'] !== "admin" && $_SESSION['role'] !== "user") {
  header("Location: ../admin/auth/login.php");
  exit;
}
include_once("includes/header.php"); 
include_once("includes/navbar.php");
include_once("includes/db.php");

?>


<!-- Content Wrapper -->
<div id="content-wrapper" class="d-flex flex-column">

  <!-- Main Content -->
  <div id="content">

    <!-- Topbar -->
    <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

      <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
        <i class="fa fa-bars"></i>
      </button>

      <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
        <div class="input-group">
          <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..."
            aria-label="Search" aria-describedby="basic-addon2">
          <div class="input-group-append">
            <button class="btn btn-primary" type="button">
              <i class="fas fa-search fa-sm"></i>
            </button>
          </div>
        </div>
      </form>
      <ul class="navbar-nav ml-auto">

        <li class="nav-item dropdown no-arrow d-sm-none">
          <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button" data-toggle="dropdown"
            aria-haspopup="true" aria-expanded="false">
            <i class="fas fa-search fa-fw"></i>
          </a>
          <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in" aria-labelledby="searchDropdown">
            <form class="form-inline mr-auto w-100 navbar-search">
              <div class="input-group">
                <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..."
                  aria-label="Search" aria-describedby="basic-addon2">
                <div class="input-group-append">
                  <button class="btn btn-primary" type="button">
                    <i class="fas fa-search fa-sm"></i>
                  </button>
                </div>
              </div>
            </form>
          </div>
        </li>

        <li class="nav-item dropdown no-arrow mx-1">
          <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button" data-toggle="dropdown"
            aria-haspopup="true" aria-expanded="false">
            <i class="fas fa-bell fa-fw"></i>
            <span class="badge badge-danger badge-counter">3+</span>
          </a>
          <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
            aria-labelledby="alertsDropdown">
            <h6 class="dropdown-header">
              Alerts Center
            </h6>
            <a class="dropdown-item d-flex align-items-center" href="#">
              <div class="mr-3">
                <div class="icon-circle bg-primary">
                  <i class="fas fa-file-alt text-white"></i>
                </div>
              </div>
              <div>
                <div class="small text-gray-500">December 12, 2019</div>
                <span class="font-weight-bold">A new monthly report is ready to download!</span>
              </div>
            </a>
            <a class="dropdown-item d-flex align-items-center" href="#">
              <div class="mr-3">
                <div class="icon-circle bg-success">
                  <i class="fas fa-donate text-white"></i>
                </div>
              </div>
              <div>
                <div class="small text-gray-500">December 7, 2019</div>
                $290.29 has been deposited into your account!
              </div>
            </a>
            <a class="dropdown-item d-flex align-items-center" href="#">
              <div class="mr-3">
                <div class="icon-circle bg-warning">
                  <i class="fas fa-exclamation-triangle text-white"></i>
                </div>
              </div>
              <div>
                <div class="small text-gray-500">December 2, 2019</div>
                Spending Alert: We've noticed unusually high spending for your account.
              </div>
            </a>
            <a class="dropdown-item text-center small text-gray-500" href="#">Show All Alerts</a>
          </div>
        </li>


        <div class="topbar-divider d-none d-sm-block"></div>

        <li class="nav-item dropdown no-arrow">
          <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown"
            aria-haspopup="true" aria-expanded="false">
            <span class="mr-2 d-none d-lg-inline text-gray-600 small">HI <?php echo $_SESSION['username']; ?></span>
            <img class="img-profile rounded-circle" src="img/undraw_profile.svg">
          </a>
          <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
            <a class="dropdown-item" href="#">
              <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
              Profile
            </a>
            <a class="dropdown-item" href="#">
              <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
              Settings
            </a>
            <a class="dropdown-item" href="#">
              <i class="fas fa-list fa-sm fa-fw mr-2 text-gray-400"></i>
              Activity Log
            </a>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
              <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
              Logout
            </a>
          </div>
        </li>

      </ul>

    </nav>
    <div class="container-fluid">

      <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
          Rekap PK Hariann
        </h1>

        <a href="export.php" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
          <i class="fas fa-download fa-sm text-white-50"></i> Export to Excel
        </a>


        <!-- <form action="upload.php" method="post" enctype="multipart/form-data">
          <div class="form-group">
            <label for="fileUpload">Upload File (.xlsx or .csv):</label>
          </div> -->
        <button type="submit" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-s" data-toggle="modal"
          data-target="#modalUpload">Upload Pembawaan</button>
        <div class="modal fade" id="modalUpload" tabindex="-1" role="dialog" aria-labelledby="ModalLabel"
          aria-hidden="true">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="modalUpload">Upload File (.xlsx or .csv)</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <form action="upload.php" method="post" enctype="multipart/form-data">
                <div class="modal-body">
                  <div class="form-group">
                    <label for="fileUpload">Upload File (.xlsx or .csv):</label>
                    <input type="file" name="file" id="fileUpload" class="form-control" accept=".xlsx, .csv" required>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                  <button type="submit" name="uploadbtn" class="btn btn-primary">Upload</button>
                </div>
              </form>
            </div>
          </div>
        </div>


        <a href="#addAdminModal" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm" data-toggle="modal"
          data-target="#addAdminModal"><i class="fas fa-plus fa-sm text-white-50"></i> Tambah Petugas</a>

        <div class="modal fade" id="addAdminModal" tabindex="-1" role="dialog" aria-labelledby="ModalLabel"
          aria-hidden="true">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Admin Data</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <form action="code.php" method="POST">

                <div class="modal-body">

                  <div class="form-group">
                    <label> Username </label>
                    <input type="text" name="username" class="form-control" placeholder="Enter Username">
                  </div>
                  <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Enter Email">
                  </div>
                  <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Enter Password">
                  </div>
                  <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="confirmpassword" class="form-control" placeholder="Confirm Password">
                  </div>
                  <div class="form-group">
                    <label>Role</label>
                    <select name="role" class="form-control" required>
                      <option value="petugas">Petugas</option>
                      <option value="admin">Admin</option>
                    </select>
                  </div>

                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                  <button type="submit" name="registerbtn" class="btn btn-primary">Save</button>
                </div>

              </form>

            </div>
          </div>
        </div>
      </div>

      <div class="modal fade" id="successModal" tabindex="-1" role="dialog" aria-labelledby="successModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
          <div class="modal-content">
            <div class="modal-body text-center">
              <i class="fas fa-check-circle fa-3x text-success"></i>
              <h4 class="mt-3">Admin Berhasil Ditambahkan!</h4>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
          </div>
        </div>
      </div>
      <?php if (isset($_SESSION['success'])): ?>
      <script>
      $(document).ready(function() {
        $('#successModal').modal('show');
      });
      </script>
      <?php unset($_SESSION['success']); // Menghapus session setelah ditampilkan ?>
      <?php endif; ?>




      <!-- <div class="row"> -->


      <?php
// Pastikan koneksi database $con sudah ada dan valid
if (!$con) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
$data = []; // Inisialisasi array kosong

$query = "SELECT tbl_rekap.*, tbl_upload.pk_diterima 
          FROM tbl_rekap 
          JOIN tbl_upload ON tbl_rekap.id_upload = tbl_upload.id 
          ORDER BY tbl_rekap.nama_petugas, tbl_upload.pk_diterima"; 
$query_run = mysqli_query($con, $query);

if ($query_run) {
    // Proses pengelompokan data berdasarkan petugas dan tanggal
    while ($row = mysqli_fetch_assoc($query_run)) {
        $key = $row['nama_petugas'];
        $tanggal = $row['pk_diterima'];

        // Jika petugas sudah ada, kita tambahkan data yang baru
        if (!isset($data[$key])) {
            $data[$key] = [
                'nama_petugas' => $row['nama_petugas'],
                'pembawaan_pk' => [],
                'realisasi_pk' => [],
                'sisa_pk' => [],
                'status' => [] // Inisialisasi status
            ];
        }

        // Menyimpan data berdasarkan tanggal dan menambahkan jumlah jika ada
        $data[$key]['pembawaan_pk'][$tanggal]['pagi'] = isset($data[$key]['pembawaan_pk'][$tanggal]['pagi']) 
            ? $data[$key]['pembawaan_pk'][$tanggal]['pagi'] + $row['pembawaan_pk_pagi'] 
            : $row['pembawaan_pk_pagi'];
        
        $data[$key]['pembawaan_pk'][$tanggal]['sore'] = isset($data[$key]['pembawaan_pk'][$tanggal]['sore']) 
            ? $data[$key]['pembawaan_pk'][$tanggal]['sore'] + $row['pembawaan_pk_sore'] 
            : $row['pembawaan_pk_sore'];

        $data[$key]['pembawaan_pk'][$tanggal]['total_pembawaan'] = isset($data[$key]['pembawaan_pk'][$tanggal]['total_pembawaan']) 
            ? $data[$key]['pembawaan_pk'][$tanggal]['total_pembawaan'] + ($row['pembawaan_pk_pagi'] + $row['pembawaan_pk_sore']) 
            : ($row['pembawaan_pk_pagi'] + $row['pembawaan_pk_sore']);

        $data[$key]['realisasi_pk'][$tanggal]['pagi'] = isset($data[$key]['realisasi_pk'][$tanggal]['pagi']) 
            ? $data[$key]['realisasi_pk'][$tanggal]['pagi'] + $row['realisasi_pk_pagi'] 
            : $row['realisasi_pk_pagi'];

        $data[$key]['realisasi_pk'][$tanggal]['sore'] = isset($data[$key]['realisasi_pk'][$tanggal]['sore']) 
            ? $data[$key]['realisasi_pk'][$tanggal]['sore'] + $row['realisasi_pk_sore'] 
            : $row['realisasi_pk_sore'];

        $data[$key]['realisasi_pk'][$tanggal]['total_realisasi'] = isset($data[$key]['realisasi_pk'][$tanggal]['total_realisasi']) 
            ? $data[$key]['realisasi_pk'][$tanggal]['total_realisasi'] + ($row['realisasi_pk_pagi'] + $row['realisasi_pk_sore']) 
            : ($row['realisasi_pk_pagi'] + $row['realisasi_pk_sore']);


            $pembawaan = $data[$key]['pembawaan_pk'][$tanggal];
            $realisasi = $data[$key]['realisasi_pk'][$tanggal];
            
            $pembawaanpagi = $pembawaan['pagi'];
            $pembawaansore = $pembawaan['sore'];
            $pembawaantotal = $pembawaan['total_pembawaan'];
            $realisasiPagi = $realisasi['pagi'];
            $realisasiSore = $realisasi['sore'];
            $realisasiTotal = $realisasi['total_realisasi'];

       /// Correcting the Sisa PK calculation
$sisa['total_sisa_pk'] = max(0, $pembawaan['total_pembawaan'] - $realisasi['total_realisasi']);

$sisa['pagi'] = max(0, $pembawaan['pagi'] - $realisasi['pagi']);

$sisa['sore'] = max(0, $pembawaan['sore'] - $realisasi['sore']);

// Updating the 'sisa_pk' array for the correct key
$data[$key]['sisa_pk'][$tanggal] = $sisa; 

        // Menyimpan status per tanggal
        $data[$key]['status'][$tanggal] = $row['status']; 
    }
} else {
    echo "Error: " . mysqli_error($con); // Menampilkan error jika query gagal
}


// Menyiapkan unique dates
$unique_dates = [];
foreach ($data as $item) {
    $unique_dates = array_merge($unique_dates, array_keys($item['pembawaan_pk']));
}
$unique_dates = array_unique($unique_dates);
sort($unique_dates);
?>


      <!-- Area Chart -->
      <div class="col-xl-12 col-lg-10">
        <!-- <div class="card-header py-9"> -->
        <!-- <h6 class="m-0 font-weight-bold text-primary">Projects</h6> -->
        <!-- </div> -->
        <!-- Table Structure -->
        <div class="table-responsive mt-3">
          <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
            <thead>
              <tr>
                <th rowspan="2">No</th>
                <th rowspan="2">Nama Petugas</th>
                <?php
          foreach ($unique_dates as $tanggal) {
              echo "<th colspan='3'>Pembawaan PK </br>($tanggal)</th>";
              echo "<th colspan='3'>Realisasi PK </br>($tanggal)</th>";
              echo "<th colspan='3'>Sisa PK </br>($tanggal)</th>";
          }
          ?>
              </tr>
              <tr>
                <?php
          foreach ($unique_dates as $tanggal) {
              echo "<th>Pagi</th><th>Sore</th><th>Total Pembawaan</th>";
              echo "<th>Pagi</th><th>Sore</th><th>Total Realisasi</th>";
              echo "<th>Pagi</th><th>Sore</th><th>Total Sisa</th>";
          }
          ?>
              </tr>
            </thead>
            <tbody>
              <?php
        $no = 1;
        foreach ($data as $item) {
            echo "<tr>";
            echo "<td>" . $no++ . "</td>";
            echo "<td>" . htmlspecialchars($item['nama_petugas']) . "</td>";

            foreach ($unique_dates as $tanggal) {
                // Pembawaan PK
                $pembawaan = $item['pembawaan_pk'][$tanggal] ?? ['pagi' => 0, 'sore' => 0, 'total_pembawaan' => 0];
                echo "<td>" . $pembawaan['pagi'] . "</td>";
                echo "<td>" . $pembawaan['sore'] . "</td>";
                echo "<td>" . $pembawaan['total_pembawaan'] . "</td>";

                // Realisasi PK
                $realisasi = $item['realisasi_pk'][$tanggal] ?? ['pagi' => 0, 'sore' => 0, 'total_realisasi' => 0];
                echo "<td>" . $realisasi['pagi'] . "</td>";
                echo "<td>" . $realisasi['sore'] . "</td>";
                echo "<td>" . $realisasi['total_realisasi'] . "</td>";

              // Menampilkan Sisa PK
$sisa = $item['sisa_pk'][$tanggal] ?? ['pagi' => 0, 'sore' => 0, 'total_sisa_pk' => 0];
echo "<td>" . $sisa['pagi'] . "</td>";
echo "<td>" . $sisa['sore'] . "</td>";
echo "<td>" . $sisa['total_sisa_pk'] . "</td>";

            }
            echo "</tr>";
        }
        ?>
            </tbody>
          </table>
        </div>


      </div>
    </div>









  </div>
</div>





<!-- </div> -->
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->



<!-- End of Content Wrapper -->



<?php 
    include('includes/footer.php'); 
    include('includes/scripts.php');
?>