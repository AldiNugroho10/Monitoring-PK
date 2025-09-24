<?php
// Include PhpSpreadsheet
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Koneksi ke database
include_once("includes/db.php");

// Query untuk mendapatkan data
$query = "
    SELECT 
        r.id, 
        r.nama_petugas, 
        r.tanggal, 
        r.pembawaan_pk_pagi, 
        r.pembawaan_pk_sore, 
        r.realisasi_pk_pagi, 
        r.realisasi_pk_sore, 
        r.sisa_pk_pagi, 
        r.sisa_pk_sore, 
        r.keterangan AS rekap_keterangan, 
        r.status, 
        r.status_pembawaan, 
        r.status_realisasi, 
        r.status_sisa,
        u.idpel, 
        u.nama AS user_nama,
        b.bukti_image, 
        b.keterangan AS upload_keterangan, 
        b.upload_time
    FROM 
        tbl_rekap r
    LEFT JOIN 
        tbl_upload u ON r.id_upload = u.id
    LEFT JOIN 
        bukti_pk b ON u.id = b.id_upload
";

// Eksekusi query menggunakan mysqli
$result = $koneksi->query($query);

// Cek apakah ada data
if (!$result) {
    die("Query error: " . $koneksi->error);
}

// Membuat objek Spreadsheet baru
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Set Header
$sheet->setCellValue('A1', 'NO')
      ->setCellValue('B1', 'Nama Petugas')
      ->setCellValue('C1', 'Tanggal')
      ->setCellValue('D1', 'Pembawaan PK Pagi')
      ->setCellValue('E1', 'Pembawaan PK Sore')
      ->setCellValue('F1', 'Realisasi PK Pagi')
      ->setCellValue('G1', 'Realisasi PK Sore')
      ->setCellValue('H1', 'Sisa PK Pagi')
      ->setCellValue('I1', 'Sisa PK Sore')
      ->setCellValue('J1', 'Rekap Keterangan')
      ->setCellValue('K1', 'Status')
      ->setCellValue('L1', 'Status Pembawaan')
      ->setCellValue('M1', 'Status Realisasi')
      ->setCellValue('N1', 'Status Sisa')
      ->setCellValue('O1', 'IDPEL')
      ->setCellValue('P1', 'Nama')
      ->setCellValue('Q1', 'Bukti Realisasi')
      ->setCellValue('R1', 'Keterangan Realisasi')
      ->setCellValue('S1', 'Tanggal Realisasi');

// Populate data dari hasil query
$row = 2;
$no = 1;
while ($datum = $result->fetch_assoc()) {
    $sheet->setCellValue('A' . $row, $no++)
          ->setCellValue('B' . $row, $datum['nama_petugas'])
          ->setCellValue('C' . $row, $datum['tanggal'])
          ->setCellValue('D' . $row, $datum['pembawaan_pk_pagi'])
          ->setCellValue('E' . $row, $datum['pembawaan_pk_sore'])
          ->setCellValue('F' . $row, $datum['realisasi_pk_pagi'])
          ->setCellValue('G' . $row, $datum['realisasi_pk_sore'])
          ->setCellValue('H' . $row, $datum['sisa_pk_pagi'])
          ->setCellValue('I' . $row, $datum['sisa_pk_sore'])
          ->setCellValue('J' . $row, $datum['rekap_keterangan'])
          ->setCellValue('K' . $row, $datum['status'])
          ->setCellValue('L' . $row, $datum['status_pembawaan'])
          ->setCellValue('M' . $row, $datum['status_realisasi'])
          ->setCellValue('N' . $row, $datum['status_sisa'])
          ->setCellValue('O' . $row, $datum['idpel'])
          ->setCellValue('P' . $row, $datum['user_nama'])
          ->setCellValue('Q' . $row, $datum['bukti_image'])
          ->setCellValue('R' . $row, $datum['upload_keterangan'])
          ->setCellValue('S' . $row, $datum['upload_time']);
    $row++;
}

// Set header untuk mengunduh file Excel
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="export_rekap.xlsx"');
header('Cache-Control: max-age=0');

// Tulis file ke output
$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
?>
