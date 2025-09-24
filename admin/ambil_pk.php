<?php
session_start();
include_once("includes/db.php");

// Pastikan koneksi berhasil
if (!$con) {
    die(json_encode(['success' => false, 'error' => 'Koneksi database gagal.']));
}

// Pastikan hanya metode POST yang diizinkan
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Metode request tidak valid.']);
    exit;
}

// Pastikan hanya admin atau user yang boleh mengakses
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'user'])) {
    echo json_encode(['success' => false, 'error' => 'Akses ditolak.']);
    exit;
}

// Validasi data input
if (!isset($_POST['id_upload'], $_POST['shift'], $_POST['keterangan'])) {
    echo json_encode(['success' => false, 'error' => 'Data tidak lengkap.']);
    exit;
}

$id_upload = $_POST['id_upload'];
$shift = $_POST['shift'];
$keterangan = $_POST['keterangan'];
$pelaksana = $_SESSION['username']; // Ambil dari session
$id_petugas = $_SESSION['id']; // Ambil dari session
$nama_petugas = $_SESSION['username']; // Ambil username dari session untuk nama_petugas

// Validasi nilai shift
if ($shift !== 'pagi' && $shift !== 'sore') {
    echo json_encode(['success' => false, 'error' => 'Shift tidak valid.']);
    exit;
}

// Update tbl_upload
$query = "UPDATE tbl_upload 
          SET petugas_id = ?, pelaksana = ?, status = 'realisasi' 
          WHERE id = ?";
$stmt = $con->prepare($query);

if (!$stmt) {
    echo json_encode(['success' => false, 'error' => 'Terjadi kesalahan pada persiapan query.']);
    exit;
}

$stmt->bind_param("isi", $id_petugas, $pelaksana, $id_upload);

if ($stmt->execute()) {
    // Update nama_petugas dan status_pembawaan pada tabel tbl_rekap
    $updateQuery = "UPDATE tbl_rekap 
                    SET nama_petugas = ?, status_pembawaan = 'selesai' 
                    WHERE id_upload = ?";
    $updateStmt = $con->prepare($updateQuery);

    if (!$updateStmt) {
        echo json_encode(['success' => false, 'error' => 'Terjadi kesalahan pada persiapan query untuk rekap.']);
        exit;
    }

    $updateStmt->bind_param("ss", $nama_petugas, $id_upload);

    // Eksekusi query dan cek hasilnya
    if ($updateStmt->execute()) {
        // Cek berapa baris yang terpengaruh
        if ($updateStmt->affected_rows > 0) {
            echo json_encode(['success' => true, 'redirectUrl' => 'keseluruhan.php']);
        } else {
            echo json_encode(['success' => false, 'error' => 'Tidak ada perubahan pada data rekap.']);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Terjadi kesalahan dalam memperbarui tabel rekap.']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Terjadi kesalahan dalam menyimpan data bukti PK.']);
}

$stmt->close();
$con->close();
?>
