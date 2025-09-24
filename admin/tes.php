<?php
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

      <!-- Search Form -->
      <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
        <div class="input-group">
          <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..." aria-label="Search" aria-describedby="basic-addon2">
          <div class="input-group-append">
            <button class="btn btn-primary" type="button">
              <i class="fas fa-search fa-sm"></i>
            </button>
          </div>
        </div>
      </form>

      <!-- Navbar Items -->
      <ul class="navbar-nav ml-auto">

        <!-- Alerts Dropdown -->
        <li class="nav-item dropdown no-arrow mx-1">
          <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="fas fa-bell fa-fw"></i>
            <span class="badge badge-danger badge-counter">3+</span>
          </a>
          <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="alertsDropdown">
            <h6 class="dropdown-header">Alerts Center</h6>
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
            <a class="dropdown-item text-center small text-gray-500" href="#">Show All Alerts</a>
          </div>
        </li>

        <!-- Messages Dropdown -->
        <li class="nav-item dropdown no-arrow mx-1">
          <a class="nav-link dropdown-toggle" href="#" id="messagesDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="fas fa-envelope fa-fw"></i>
            <span class="badge badge-danger badge-counter">7</span>
          </a>
          <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="messagesDropdown">
            <h6 class="dropdown-header">Message Center</h6>
            <a class="dropdown-item d-flex align-items-center" href="#">
              <div class="dropdown-list-image mr-3">
                <img class="rounded-circle" src="img/undraw_profile_1.svg" alt="...">
                <div class="status-indicator bg-success"></div>
              </div>
              <div class="font-weight-bold">
                <div class="text-truncate">Hi there! I am wondering if you can help me with a problem I've been having.</div>
                <div class="small text-gray-500">Emily Fowler · 58m</div>
              </div>
            </a>
            <a class="dropdown-item text-center small text-gray-500" href="#">Read More Messages</a>
          </div>
        </li>

        <!-- User Dropdown -->
        <li class="nav-item dropdown no-arrow">
          <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <span class="mr-2 d-none d-lg-inline text-gray-600 small">Douglas McGee</span>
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
            <div class="dropdown-divider"></div>
            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
              <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
              Logout
            </a>
          </div>
        </li>

      </ul>

    </nav>

    <!-- Page Content -->
    <div class="container-fluid">
      <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Rekap PK Hariann</h1>
        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i class="fas fa-download fa-sm text-white-50"></i> Export to Excel</a>
        <button type="submit" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-s" data-toggle="modal" data-target="#modalUpload">Upload Pembawaan</button>

        <!-- Upload Modal -->
        <div class="modal fade" id="modalUpload" tabindex="-1" role="dialog" aria-labelledby="ModalLabel" aria-hidden="true">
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

        <!-- Add Admin Modal -->
        <a href="#addAdminModal" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm" data-toggle="modal" data-target="#addAdminModal"><i class="fas fa-plus fa-sm text-white-50"></i> Tambah Petugas</a>
        <div class="modal fade" id="addAdminModal" tabindex="-1" role="dialog" aria-labelledby="ModalLabel" aria-hidden="true">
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
                    <label>Username</label>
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

      <!-- Data Table -->
      <table class="table table-bordered table-striped table-hover">
        <thead>
          <tr>
            <th>Nama Petugas</th>
            <th colspan="2">Pembawaan PK</th>
            <th colspan="2">Realisasi PK</th>
            <th colspan="2">Sisa PK</th>
          </tr>
          <tr>
            <th></th>
            <th>Pagi</th>
            <th>Sore</th>
            <th>Pagi</th>
            <th>Sore</th>
            <th>Pagi</th>
            <th>Sore</th>
          </tr>
        </thead>
        <tbody>
          <?php
            // Process your data here
            $unique_dates = array_unique(array_column($data, 'tgl'));
            sort($unique_dates);
            foreach ($unique_dates as $date) {
              echo '<tr><td colspan="7" class="text-center font-weight-bold">'.$date.'</td></tr>';
              foreach ($data as $row) {
                if ($row['tgl'] === $date) {
                  echo '<tr>';
                  echo '<td>' . htmlspecialchars($row['nama_petugas']) . '</td>';
                  echo '<td>' . number_format($row['pagi'], 0, ',', '.') . '</td>';
                  echo '<td>' . number_format($row['sore'], 0, ',', '.') . '</td>';
                  echo '<td>' . number_format($row['realisasi_pagi'], 0, ',', '.') . '</td>';
                  echo '<td>' . number_format($row['realisasi_sore'], 0, ',', '.') . '</td>';
                  echo '<td>' . number_format($row['sisa_pagi'], 0, ',', '.') . '</td>';
                  echo '<td>' . number_format($row['sisa_sore'], 0, ',', '.') . '</td>';
                  echo '</tr>';
                }
              }
            }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include_once("includes/footer.php"); ?>
