<?php 



//buat koneksi
$koneksi = mysqli_connect("localhost", "root", "", "laporan");
$host = "localhost";
$user = "root";
$dbpass = "";
$dbname = "laporan";


// if ($koneksi) {
//   # code...
//   echo "koneksi berhasil";
// } else {
//   # code...
//   echo "koneksi gagal";
// }
// config.php

require_once 'vendor/autoload.php'; // Pastikan path ini sesuai

// url induk
define('BASE_URL',  'http://localhost/monitoring/admin/');
