<?php 
include("includes/header.php"); 
include("includes/topbar.php"); 
include("includes/navbar.php");
include("includes/db.php");
?>
    <div class="container-fluid">

      <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
          Rekap PK Hariann
        </h1>
        <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
            class="fas fa-download fa-sm text-white-50"></i> Export to Excel</a>
      </div>

      
      <?php if (isset($_SESSION['success'])): ?>
      <script>
      $(document).ready(function() {
        $('#successModal').modal('show');
      });
      </script>
      <?php unset($_SESSION['success']); // Menghapus session setelah ditampilkan ?>
      <?php endif; ?>

      <?php
      // Koneksi ke database
      $data = []; // Inisialisasi array kosong

      // Ambil data dari tbl_rekap dengan status pembawaan, realisasi, dan sisa
      $query = "SELECT * FROM tbl_rekap ORDER BY nama_petugas, tanggal"; 
      $query_run = mysqli_query($con, $query);

      if ($query_run) {
          while ($row = mysqli_fetch_assoc($query_run)) {
              $key = $row['nama_petugas'];
              $tanggal = $row['tanggal'];

              if (!isset($data[$key])) {
                  $data[$key] = [
                      'nama_petugas' => $row['nama_petugas'],
                      'pembawaan_pk' => [],
                      'realisasi_pk' => [],
                      'sisa_pk' => [],
                  ];
              }

              // Menyimpan data berdasarkan tanggal
              $data[$key]['pembawaan_pk'][$tanggal] = [
                  'pagi' => $row['pembawaan_pk_pagi'],
                  'sore' => $row['pembawaan_pk_sore'],
                  'total_pembawaan' => $row['pembawaan_pk_pagi'] + $row['pembawaan_pk_sore'],
                  'status' => $row['status_pembawaan']  // Status pembawaan
              ];
              $data[$key]['realisasi_pk'][$tanggal] = [
                  'pagi' => $row['realisasi_pk_pagi'],
                  'sore' => $row['realisasi_pk_sore'],
                  'total_realisasi' => $row['realisasi_pk_pagi'] + $row['realisasi_pk_sore'],
                  'status' => $row['status_realisasi'] // Status realisasi
              ];
              $data[$key]['sisa_pk'][$tanggal] = [
                  'pagi' => $row['sisa_pk_pagi'],
                  'sore' => $row['sisa_pk_sore'],
                  'total_sisa_pembawaan_dan_realisasi' => $row['sisa_pk_pagi'] + $row['sisa_pk_sore'],
                  'status' => $row['status_sisa'] // Status sisa
              ];
          }
      }
      ?>

      <!-- Displaying grouped data -->
      <div class="row">
        <?php foreach ($data as $petugas => $details): ?>
        <div class="col-lg-12 mb-4">
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary"><?php echo $details['nama_petugas']; ?></h6>
            </div>
            <div class="card-body">
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th>Tanggal</th>
                    <th>Pembawaan Pagi</th>
                    <th>Pembawaan Sore</th>
                    <th>Total Pembawaan</th>
                    <th>Status Pembawaan</th>
                    <th>Realisasi Pagi</th>
                    <th>Realisasi Sore</th>
                    <th>Total Realisasi</th>
                    <th>Status Realisasi</th>
                    <th>Sisa Pagi</th>
                    <th>Sisa Sore</th>
                    <th>Total Sisa</th>
                    <th>Status Sisa</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($details['pembawaan_pk'] as $tanggal => $pembawaan): ?>
                  <tr>
                    <td><?php echo $tanggal; ?></td>
                    <td><?php echo $pembawaan['pagi']; ?></td>
                    <td><?php echo $pembawaan['sore']; ?></td>
                    <td><?php echo $pembawaan['total_pembawaan']; ?></td>
                    <td><?php echo $pembawaan['status']; ?></td>
                    <td><?php echo $details['realisasi_pk'][$tanggal]['pagi']; ?></td>
                    <td><?php echo $details['realisasi_pk'][$tanggal]['sore']; ?></td>
                    <td><?php echo $details['realisasi_pk'][$tanggal]['total_realisasi']; ?></td>
                    <td><?php echo $details['realisasi_pk'][$tanggal]['status']; ?></td>
                    <td><?php echo $details['sisa_pk'][$tanggal]['pagi']; ?></td>
                    <td><?php echo $details['sisa_pk'][$tanggal]['sore']; ?></td>
                    <td><?php echo $details['sisa_pk'][$tanggal]['total_sisa_pembawaan_dan_realisasi']; ?></td>
                    <td><?php echo $details['sisa_pk'][$tanggal]['status']; ?></td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <!-- /.container-fluid -->
  </div>

</div>
<!-- End of Main Content -->

</div>
<!-- End of Content Wrapper -->

<?php include("includes/scripts.php"); ?>
<?php include("includes/footer.php"); ?>