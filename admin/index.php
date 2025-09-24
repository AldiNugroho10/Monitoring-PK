<?php

session_start();
if ($_SESSION['role'] !== "admin" && $_SESSION['role'] !== "user") {
  header("Location: ../admin/auth/login.php");
  exit;
}

include("includes/header.php"); 
include("includes/db.php");
include("includes/navbar.php");
include("includes/topbar.php");

?>



</nav>
<div class="container-fluid">

  <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">
      Rekap PK Hariann
    </h1>
    <?php if ($_SESSION['role'] === "admin"){ ?>
    <a href="export.php" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
      <i class="fas fa-download fa-sm text-white-50"></i> Export to Excel
    </a>
    <?php } ?>


    <?php if ($_SESSION['role'] === "admin"){ ?>
    <button type="submit" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-s" data-toggle="modal"
      data-target="#modalUpload">Upload Pembawaan</button>
    <?php } ?>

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
    <?php if ($_SESSION['role'] === "admin"){ ?>
    <a href="#addAdminModal" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm" data-toggle="modal"
      data-target="#addAdminModal"><i class="fas fa-plus fa-sm text-white-50"></i> Tambah Petugas</a>
    <?php } ?>
  </div>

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
  <?php if (isset($_SESSION['success'])): ?>
  <script>
  $(document).ready(function() {
    $('#successModal').modal('show');
  });
  </script>
  <?php unset($_SESSION['success']); // Menghapus session setelah ditampilkan ?>
  <?php endif; ?>
  <!-- </div> -->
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


  <!-- Content Row -->
  <div class="row">

    <?php
// Query to fetch data with job 'PB 1F (TANPA BELALAI)'
$query = "SELECT * FROM tbl_laporan WHERE pekerjaan = 'PB 1F (TANPA BELALAI) '";
$query_run = mysqli_query($con, $query);

// Count the number of results
$count = mysqli_num_rows($query_run);
?>

    <!-- Earnings (Monthly) Card Example -->
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-primary shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                Pasang Baru
              </div>
              <div class="h5 mb-0 font-weight-bold text-gray-800">
                <?php echo $count; // Display the count of 'PB 1F (TANPA BELALAI)' ?>
              </div>
            </div>
            <div class="col-auto">
              <i class="fas fa-calendar fa-2x text-gray-300"></i>
            </div>
          </div>
        </div>
      </div>
    </div>

    <?php
// Query to fetch the total count for RD 1F and MIGRASI 1F
$query = "
    SELECT 
        SUM(CASE WHEN pekerjaan = 'RD 1F' THEN 1 ELSE 0 END) as rd_count,
        SUM(CASE WHEN pekerjaan = 'MIGRASI 1F' THEN 1 ELSE 0 END) as migrasi_count
    FROM tbl_laporan
";
$query_run = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($query_run);

// Calculate total count for both job types
$total_count = $row['rd_count'] + $row['migrasi_count'];
?>

    <!-- Earnings (Monthly) Card Example -->
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-success shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                Rubah Daya
              </div>
              <div class="h5 mb-0 font-weight-bold text-gray-800">
                <?php echo $total_count; // Display the total count for RD 1F & MIGRASI 1F ?>
              </div>
            </div>
            <div class="col-auto">
              <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
            </div>
          </div>
        </div>
      </div>
    </div>


    <?php
// Query to fetch the total count for GANTI KWH LPB BON DG 1F and GANTI KWH MEKANIK BON DG 1F
$query = "
    SELECT 
        SUM(CASE WHEN pekerjaan = 'GANTI KWH LPB BON DG 1F' THEN 1 ELSE 0 END) as gkm_count,
        SUM(CASE WHEN pekerjaan = 'GANTI KWH MEKANIK BON DG 1F' THEN 1 ELSE 0 END) as gkmb_count
    FROM tbl_laporan
";
$query_run = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($query_run);

// Calculate total count for both job types
$gkm_count = $row['gkm_count'] + $row['gkmb_count'];
?>

    <!-- Earnings (Monthly) Card Example -->
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-info shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Ganti KWH Meter</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800">
                <?php echo $gkm_count; // Display the total count ?></div>
              <div class="row no-gutters align-items-center">
                <div class="col-auto">
                  <!-- Removed percentage display -->
                </div>
                <div class="col">
                  <div class="">
                    <!-- <div class="progress-bar bg-info" role="progressbar" style="width: 100%" aria-valuenow="100" -->
                    <!-- aria-valuemin="0" aria-valuemax="100"></div> -->
                  </div>
                </div>
              </div>
            </div>
            <div class="col-auto">
              <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
            </div>
          </div>
        </div>
      </div>
    </div>


    <?php
// Query to fetch data with job 'PB 1F (TANPA BELALAI)'
$query = "SELECT * FROM tbl_petugas ";
$query_run = mysqli_query($con, $query);

// Count the number of results
$petugas_count = mysqli_num_rows($query_run);
?>
    <!-- Pending Requests Card Example -->
    <div class="col-xl-3 col-md-6 mb-4">
      <div class="card border-left-warning shadow h-100 py-2">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col mr-2">
              <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                Daftar Petugas</div>
              <div class="h5 mb-0 font-weight-bold text-gray-800">
                <?php echo $petugas_count; // Display the total count ?></div>
            </div>
            <div class="col-auto">
              <i class="fas fa-comments fa-2x text-gray-300"></i>
            </div>
          </div>

        </div>
      </div>
    </div>

    <div class="container">
      <!-- Content Row -->
      <div class="row">

        <div class="col-xl-8 col-lg-10">
          <?php
// Establish database connection
$conn = new mysqli('localhost', 'root', '', 'laporan');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query for Bar Chart Data (Tiket Sold)
$queryBarChart = "SELECT tbl_upload.pekerjaan, COUNT(bukti_pk.id) as total_pk_terpasang 
          FROM tbl_upload  
          JOIN bukti_pk ON bukti_pk.id_upload = tbl_upload.id 
          GROUP BY tbl_upload.pekerjaan";
$resultBarChart = $conn->query($queryBarChart);

// Query for Pie Chart Data (Tiket Sold by Type)
$queryPieChart = "SELECT pekerjaan, COUNT(*) as jumlah FROM tbl_upload GROUP BY pekerjaan";
$resultPieChart = $conn->query($queryPieChart);

// Query for Area Chart Data (Ticket Stock and Sold)
$queryAreaChart = "SELECT tbl_upload.pekerjaan, 
                         SUM(CASE WHEN status = 'pembawaan' THEN 1 ELSE 0 END) AS pembawaan,
                         SUM(CASE WHEN status = 'realisasi' THEN 1 ELSE 0 END) AS realisasi
                  FROM tbl_upload 
                  GROUP BY tbl_upload.pekerjaan";

$resultAreaChart = $conn->query($queryAreaChart);

// Fetching the data for the charts
$barChartLabels = [];
$barChartData = [];
while ($row = $resultBarChart->fetch_assoc()) {
    $barChartLabels[] = $row['pekerjaan'];
    $barChartData[] = $row['total_pk_terpasang'];
}

$pieChartLabels = [];
$pieChartData = [];
while ($row = $resultPieChart->fetch_assoc()) {
    $pieChartLabels[] = $row['pekerjaan'];
    $pieChartData[] = $row['jumlah'];
}
$areaChartLabels = [];
$areaChartData = [];
while ($row = $resultAreaChart->fetch_assoc()) {
    $areaChartLabels[] = $row['pekerjaan'];  // Correct label for the area chart
    $areaChartData[] = [
        'pembawaan' => $row['pembawaan'],  // Correct value for 'pembawaan'
        'realisasi' => $row['realisasi']   // Correct value for 'realisasi'
    ];
}


$conn->close();
?>

          <!-- Area Chart -->
          <div class="card shadow mb-2">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Area Chart</h6>
            </div>
            <div class="card-body">
              <div class="chart-area">
                <canvas id="myAreaChart"></canvas>
              </div>
            </div>
          </div>

          <!-- Bar Chart -->
          <div class="card shadow mb-2">
            <div class="card-header py-3 margin-left-100">
              <h6 class="m-0 font-weight-bold text-primary">Bar Chart</h6>
            </div>
            <div class="card-body">
              <div class="chart-bar">
                <canvas id="myBarChart"></canvas>
              </div>
            </div>
          </div>

        </div>
        <!-- Donut Chart -->
        <div class="col-xl-4 col-lg-5">
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Donut Chart</h6>
            </div>
            <div class="card-body">
              <div class="chart-pie pt-4">
                <canvas id="myPieChart"></canvas>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- </div> -->
  <!-- Chart JS -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
  // Bar Chart
var ctxBar = document.getElementById('myBarChart').getContext('2d');
var myBarChart = new Chart(ctxBar, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($barChartLabels); ?>,
        datasets: [{
            label: 'Jumlah PK Terpasang',
            data: <?php echo json_encode($barChartData); ?>,
            backgroundColor: 'rgba(54, 162, 235, 0.2)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    precision: 0, // Menampilkan bilangan bulat saja
                    callback: function(value) {
                        if (value % 1 === 0) { // Pastikan hanya bilangan bulat
                            return value;
                        }
                    }
                }
            }
        }
    }
});



  // Pie Chart
  var ctxPie = document.getElementById('myPieChart').getContext('2d');
  var myPieChart = new Chart(ctxPie, {
    type: 'pie',
    data: {
      labels: <?php echo json_encode($pieChartLabels); ?>,
      datasets: [{
        label: 'Jenis Pekerjaan',
        data: <?php echo json_encode($pieChartData); ?>,
        backgroundColor: ['#FF5733', '#33FF57', '#3357FF'],
        borderColor: '#ffffff',
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: {
          position: 'top',
        },
        tooltip: {
          callbacks: {
            label: function(tooltipItem) {
              return tooltipItem.label + ': ' + tooltipItem.raw + ' Tiket';
            }
          }
        }
      }
    }
  });

  function fetchNotifications() {
    $.ajax({
      url: 'notifikasi.php',
      method: 'GET',
      success: function(data) {
        const result = JSON.parse(data);
        const newTransactions = result.new_transactions;

        // Update badge counter
        const badge = $('.badge-counter');
        if (newTransactions > 0) {
          badge.text(newTransactions).removeClass('d-none');
        } else {
          badge.addClass('d-none');
        }
      }
    });
  }

  // Fetch notifications every 10 seconds
  setInterval(fetchNotifications, 10000);
  fetchNotifications(); // Initial call

  $('#alertsDropdown').on('click', function() {
    $.ajax({
      url: 'notifikasi_read.php',
      method: 'POST',
      success: function() {
        fetchNotifications(); // Refresh notifications after marking as read
      }
    });
  });

  // Area Chart
  var ctxArea = document.getElementById('myAreaChart').getContext('2d');
  var myAreaChart = new Chart(ctxArea, {
    type: 'line',
    data: {
      labels: <?php echo json_encode($areaChartLabels); ?>,
      datasets: [{
          label: 'Pembawaan',
          data: <?php echo json_encode(array_column($areaChartData, 'pembawaan')); ?>, // Correct data for pembawaan
          fill: true,
          backgroundColor: 'rgba(54, 162, 235, 0.2)',
          borderColor: 'rgba(54, 162, 235, 1)',
          borderWidth: 1
        },
        {
          label: 'Realisasi',
          data: <?php echo json_encode(array_column($areaChartData, 'realisasi')); ?>, // Correct data for realisasi
          fill: true,
          backgroundColor: 'rgba(255, 99, 132, 0.2)',
          borderColor: 'rgba(255, 99, 132, 1)',
          borderWidth: 1
        }
      ]
    },
    options: {
      responsive: true,
      plugins: {
        legend: {
          position: 'top',
        },
        tooltip: {
          callbacks: {
            label: function(tooltipItem) {
              return tooltipItem.dataset.label + ': ' + tooltipItem.raw + ' Tiket';
            }
          }
        }
      },
      scales: {
        y: {
          beginAtZero: true
        }
      }
    }
  });
  </script>



  <?php 
    include('includes/footer.php'); 
    include('includes/scripts.php');
?>