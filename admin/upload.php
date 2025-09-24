<?php
// Include database connection
include("includes/db.php");

// Pastikan PhpSpreadsheet sudah dimuat
require __DIR__ . '/vendor/autoload.php';
// Set timezone to Jakarta (WIB)
date_default_timezone_set('Asia/Jakarta');

use PhpOffice\PhpSpreadsheet\IOFactory;

function validateDate($date, $format = 'Y-m-d') {
    $d = DateTime::createFromFormat($format, $date);
    if ($d && $d->format($format) === $date) {
        return true;
    }

    // Cek jika format memiliki jam
    $dWithTime = DateTime::createFromFormat('Y-m-d H:i:s', $date);
    return $dWithTime && $dWithTime->format('Y-m-d H:i:s') === $date;
}

// Function untuk menyimpan informasi file upload ke tbl_upload dan mendapatkan ID
function saveUploadInfo($conn, $pelaksana, $pkditerima, $pekerjaan, $petugasName, $idpel, $alamat, $status, $petugasId) {
    // Mengubah petugas_id menjadi NULL jika petugas belum ditugaskan
    $petugasId = ($petugasId == 0) ? NULL : $petugasId;

    $stmt = $conn->prepare("INSERT INTO tbl_upload (pelaksana, pk_diterima, pekerjaan, nama, idpel, alamat, status, petugas_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $status = "pembawaan"; // Sesuaikan dengan nilai yang valid di database
    $stmt->bind_param("sssssssi", $pelaksana, $pkditerima, $pekerjaan, $petugasName, $idpel, $alamat, $status, $petugasId);
    if ($stmt->execute()) {
        return $conn->insert_id; // Mengembalikan ID upload yang baru disisipkan
    } else {
        echo "Error: " . $stmt->error . "<br>"; // Debugging hanya jika ada error pada query
        return false;
    }
}

function insertOrUpdateLaporan($conn, $pekerjaan, $pelaksana, $pkditerima, $upload_id, $petugas_id) {
    // Validasi input
    if (empty($pekerjaan) || empty($pelaksana) || empty($pkditerima) || empty($upload_id)) {
        echo "Error: Parameter input tidak valid.<br>";
        return false;
    }

    // Pastikan petugas_id NULL jika petugas_id == 0
    $petugas_id = ($petugas_id == 0) ? null : $petugas_id;

    // Query INSERT ke tbl_laporan
    $query = "INSERT INTO tbl_laporan (pekerjaan, pelaksana, tanggal, upload_id, petugas_id) 
              VALUES (?, ?, ?, ?, ?)";
    $stmtLaporan = $conn->prepare($query);
    if (!$stmtLaporan) {
        echo "Error: " . $conn->error . "<br>";
        return false;
    }

    // Bind parameter
    $stmtLaporan->bind_param("ssssi", $pekerjaan, $pelaksana, $pkditerima, $upload_id, $petugas_id);

    // Eksekusi query
    if ($stmtLaporan->execute()) {
        return true;
    } else {
        echo "Error saat memasukkan data ke tbl_laporan: " . $stmtLaporan->error . "<br>";
        return false;
    }
}
//
function checkIdpelExists($conn, $idpel) {
    $stmt = $conn->prepare("SELECT id FROM tbl_upload WHERE idpel = ?");
    $stmt->bind_param("s", $idpel);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->num_rows > 0; // Kembalikan true jika idpel sudah ada
}

// Function untuk insert ke tbl_rekap tanpa penjumlahan
function insertRekapWithoutSum($conn, $pelaksana, $pkditerima, $pembawaanPkPagi, $pembawaanPkSore, $id_upload) {
    // Query INSERT ke tbl_rekap tanpa penjumlahan
    $stmtInsertRekap = $conn->prepare("INSERT INTO tbl_rekap (nama_petugas, tanggal, pembawaan_pk_pagi, pembawaan_pk_sore, status, id_upload) VALUES (?, ?, ?, ?, 'pembawaan', ?)");
    $stmtInsertRekap->bind_param("ssiii", $pelaksana, $pkditerima, $pembawaanPkPagi, $pembawaanPkSore, $id_upload);
    if ($stmtInsertRekap->execute()) {
       
    } else {
        echo "Error saat memasukkan data ke tbl_rekap: " . $stmtInsertRekap->error . "<br>";
    }
}

// Menambahkan fungsi untuk memeriksa nama petugas
function getPetugasId($conn, $petugasName) {
    if (empty($petugasName)) {
        return false; // Kembalikan false jika nama petugas kosong
    }

    // Menggunakan trim() untuk menghilangkan spasi ekstra di depan dan belakang
    $petugasName = trim($petugasName);

    $stmtPetugas = $conn->prepare("SELECT id FROM tbl_petugas WHERE nama = ?");
    $stmtPetugas->bind_param("s", $petugasName);
    $stmtPetugas->execute();
    $resultPetugas = $stmtPetugas->get_result();
    
    if ($resultPetugas->num_rows > 0) {
        return $resultPetugas->fetch_assoc()['id'];
    } else {
        return false; // Kembalikan false jika tidak ditemukan
    }
}

// Check jika file di-upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['file'])) {
    $file = $_FILES['file']['tmp_name'];
    $fileType = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));

    if ($fileType == 'csv') {
        if (($handle = fopen($file, "r")) !== FALSE) {
            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                $idpel = isset($data[6]) ? trim($data[6]) : ''; // Pastikan kolom untuk idpel benar
                if (empty($idpel)) {
                    continue; // Lewati baris jika idpel kosong
                }

                // Periksa apakah idpel sudah ada
                if (checkIdpelExists($conn, $idpel)) {
                    echo "<script>alert('IDPEL sudah di-upload sebelumnya: $idpel');</script>";
                    continue; // Lewati baris ini
                }

                // Lanjutkan proses penyimpanan data jika idpel belum ada
                $pekerjaan = $data[1]; // Kolom B
                $pelaksana = isset($data[4]) ? trim($data[4]) : ''; // Kolom E
                $alamat = isset($data[5]) ? $data[5] : ''; // Kolom F
                $pkditerima = isset($data[2]) && validateDate($data[2]) ? trim($data[2]) : date('Y-m-d');
                $pembawaanPkPagi = (strtotime(date('H:i')) < strtotime('12:00')) ? 1 : 0;
                $pembawaanPkSore = (strtotime(date('H:i')) >= strtotime('12:00')) ? 1 : 0;

                if (empty($pelaksana)) {
                    continue;
                }

                $petugasId = getPetugasId($conn, $pelaksana);
                if (!$petugasId) {
                    continue;
                }

                $uploadId = saveUploadInfo($conn, $_FILES['file']['name'], $pkditerima, $pekerjaan, $pelaksana, $idpel, $alamat, 'pembawaan', $petugasId);
                insertOrUpdateLaporan($conn, $pekerjaan, $pelaksana, $pkditerima, $uploadId, $petugasId);
                insertRekapWithoutSum($conn, $pelaksana, $pkditerima, $pembawaanPkPagi, $pembawaanPkSore, $uploadId);
            }
            fclose($handle);
        } else {
            echo "Gagal membuka file CSV.";
        }
    } elseif ($fileType == 'xlsx') {
        try {
            // Baca file XLSX
            $spreadsheet = IOFactory::load($file);
            $sheetData = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);
    
            // Mulai iterasi dari baris kedua (abaikan header)
            foreach (array_slice($sheetData, 1) as $row) {
                $idpel = isset($row['G']) ? trim($row['G']) : '';
                if (empty($idpel)) {
                    continue; // Lewati baris jika IDPEL kosong
                }
    
                // Periksa apakah IDPEL sudah ada
                if (checkIdpelExists($conn, $idpel)) {
                    echo "<script>alert('IDPEL sudah di-upload sebelumnya: $idpel');</script>";
                    continue; // Lewati baris jika IDPEL sudah ada
                }
    
                // Ambil data dari kolom
                $pekerjaan = isset($row['B']) ? trim($row['B']) : ''; // Kolom B
                $pkditerima = isset($row['C']) && validateDate($row['C']) ? trim($row['C']) : date('Y-m-d'); // Kolom C
                $pelaksana = isset($row['E']) ? trim($row['E']) : ''; // Kolom E
                $alamat = isset($row['F']) ? trim($row['F']) : ''; // Kolom F
    
                if (empty($pekerjaan) || empty($pelaksana)) {
                    continue; // Lewati jika data penting kosong
                }
    
                // Ambil petugas
                $petugasName = isset($row['T']) ? trim($row['T']) : 'Belum Ditugaskan'; // Kolom T
                $petugasId = $petugasName === 'Belum Ditugaskan' ? 0 : getPetugasId($conn, $petugasName);
    
                if ($petugasId === false) {
                    $petugasName = "Belum Ditugaskan";
                    $petugasId = 0;
                }
    
                // Ambil waktu saat ini di Jakarta
                $currentTime = new DateTime('now', new DateTimeZone('Asia/Jakarta'));
                $currentHour = $currentTime->format('H');
    
                // Tentukan pagi atau sore
                $pembawaanPkPagi = ($currentHour < 12) ? 1 : 0;
                $pembawaanPkSore = ($currentHour >= 12) ? 1 : 0;
    
                // Simpan informasi file ke tbl_upload
                $uploadId = saveUploadInfo($conn, $petugasName, $pkditerima, $pekerjaan, $pelaksana, $idpel, $alamat, 'pembawaan', $petugasId);
    
                // Insert atau update tbl_laporan
                insertOrUpdateLaporan($conn, $pekerjaan, $pelaksana, $pkditerima, $uploadId, $petugasId);
    
                // Insert ke tbl_rekap tanpa penjumlahan
                insertRekapWithoutSum($conn, $petugasName, $pkditerima, $pembawaanPkPagi, $pembawaanPkSore, $uploadId);
            }
        } catch (Exception $e) {
            echo "Gagal memproses file XLSX: " . $e->getMessage();
        }
    }
    

    // Jika proses selesai tanpa error, arahkan ke keseluruhan.php
    header("Location: keseluruhan.php");
    exit;
}

?>
