<?php
include_once('includes/db.php');
// session_start();
?>
<div id="content-wrapper" class="d-flex flex-column">

  <!-- Main Content -->
  <div id="content">

    <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

      <!-- Sidebar Toggle (Topbar) -->
      <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
        <i class="fa fa-bars"></i>
      </button>

      <!-- Topbar Search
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
      </form> -->

      <!-- Topbar Navbar -->
      <ul class="navbar-nav ml-auto">

        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
        <li class="nav-item dropdown no-arrow d-sm-none">
          <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button" data-toggle="dropdown"
            aria-haspopup="true" aria-expanded="false">
            <i class="fas fa-search fa-fw"></i>
          </a>
          <!-- Dropdown - Messages -->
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

        <!-- Nav Item - Alerts -->
        <li class="nav-item dropdown no-arrow mx-1">
          <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button" data-toggle="dropdown"
            aria-haspopup="true" aria-expanded="false">
            <i class="fas fa-bell fa-fw"></i>
            <!-- Counter - Alerts -->
            <span class="badge badge-danger badge-counter" id="notificationCount">+</span>
          </a>

          

          <!-- Dropdown - Alerts -->
          <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
            aria-labelledby="alertsDropdown">
            <h6 class="dropdown-header">Alerts Center</h6>

            <!-- Notifikasi Transaksi Baru -->
            <a class="dropdown-item d-flex align-items-center" href="rekap_penjualan.php" id="transactionNotification">
              <div class="mr-3">
                <div class="icon-circle bg-primary">
                  <i class="fas fa-file-alt text-white"></i>
                </div>
              </div>
              <div>
                <div class="small text-gray-500"><?= date('F j, Y'); ?></div>
                <span class="font-weight-bold">Transaksi baru!</span>
              </div>
            </a>
            <div class="dropdown-item text-center small text-gray-500">No new transactions</div>

            <a class="dropdown-item d-flex align-items-center" href="./kelola_tiket.php"
              id="ticket_<?= $ticket['id_tiket']; ?>">
              <div class="mr-3">
                <div class="icon-circle bg-danger">
                  <i class="fas fa-exclamation-triangle text-white"></i>
                </div>
              </div>
              <div>
                <div class="small text-gray-500"></div>
                <span class="font-weight-bold">- Acara Terlewat!</span>
                <div class="small text-gray-500"></div>
              </div>
            </a>
            <div class="dropdown-item text-center small text-gray-500">Tidak ada tiket kadaluarsa</div>
          </div>

        </li>



        <div class="topbar-divider d-none d-sm-block"></div>

        <!-- Nav Item - User Information -->
        <li class="nav-item dropdown no-arrow">
          <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown"
            aria-haspopup="true" aria-expanded="false">
            <span class="mr-2 d-none d-lg-inline text-gray-600 small">Hi,
              <?= htmlspecialchars($_SESSION['username']) ?></span>
            <img class="img-profile rounded-circle" src="img/undraw_profile.svg">
          </a>
          <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
            <!-- <a class="dropdown-item" href="#">
              <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
              Profil
            </a>
            <a class="dropdown-item" href="#">
              <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
              Settings
            </a>
            <a class="dropdown-item" href="#">
              <i class="fas fa-list fa-sm fa-fw mr-2 text-gray-400"></i>
              Activity Log
            </a> -->
            <a class="dropdown-item" href="../admin/auth/logout.php">
              <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
              Logout
            </a>
            <!-- <div class="dropdown-divider"></div> -->

          </div>
        </li>
      </ul>
    </nav>
    <!-- Include jQuery (make sure this is before Bootstrap's JS) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Include Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Your custom script -->
    <script>
    $(document).ready(function() {
      $('#userDropdown').on('click', function(e) {
        $(this).next('.dropdown-menu').toggle();
      });
    });
    </script>
    <script>
    $(document).ready(function() {
      function fetchNotifications() {
        $.ajax({
          url: "../fetch_notifications.php",
          method: "GET",
          dataType: "json",
          success: function(data) {
            if (data.count > 0) {
              $("#notificationCount").text(data.count + "+");
            }
          }
        });
      }

      setInterval(fetchNotifications, 10000);
    });
    document.querySelectorAll('.dropdown-item').forEach(item => {
      item.addEventListener('click', function() {
        // Menyembunyikan notifikasi setelah diklik
        this.style.display = 'none';

        // Jika perlu, Anda bisa mengirimkan ID tiket ke server untuk menandai sebagai sudah dibaca
        // var ticketId = this.id.split('_')[1]; // Jika ID tiket ada pada elemen yang di-klik
        // console.log('ID Tiket:', ticketId);
      });
    });
    </script>