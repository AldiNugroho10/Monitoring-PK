<?php
session_start();
include_once("includes/db.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari FormData
    $idpel = $_POST['idpel'];
    $id_upload = $_POST['id_upload'];
    $pelaksana = $_POST['pelaksana'];
    $id_petugas = $_POST['id_petugas'];
    $shift = $_POST['shift'];
    $keterangan = $_POST['keterangan'];
    $imageFile = $_FILES['image'];

    // Ambil nama petugas dari session
    $nama_petugas = $_SESSION['username'];

    // Validasi file upload
    $maxSize = 5 * 1024 * 1024;
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    if (isset($imageFile) && $imageFile['error'] == 0) {
        if ($imageFile['size'] > $maxSize) {
            echo json_encode(['success' => false, 'error' => 'File terlalu besar! Maksimal ukuran file adalah 5MB.']);
            exit();
        }

        if (!in_array($imageFile['type'], $allowedTypes)) {
            echo json_encode(['success' => false, 'error' => 'Format file tidak diizinkan.']);
            exit();
        }

        // Upload file
        $uploadDir = 'uploads/';
        $fileName = time() . '_' . preg_replace("/[^a-zA-Z0-9\._-]/", "", basename($imageFile['name']));
        $uploadFile = $uploadDir . $fileName;

        if (move_uploaded_file($imageFile['tmp_name'], $uploadFile)) {
            // Simpan data ke tabel bukti_pk
            $stmt = $con->prepare("INSERT INTO bukti_pk (id_upload, id_petugas, id_pel, bukti_image, keterangan) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $id_upload, $id_petugas, $idpel, $fileName, $keterangan);

            if ($stmt->execute()) {
                // Tentukan kolom yang akan diupdate berdasarkan shift
                $realisasiColumn = ($shift == 'pagi') ? 'realisasi_pk_pagi' : 'realisasi_pk_sore';

                // Update shift dan nama_petugas pada tabel tbl_rekap
                $updateQuery = "UPDATE tbl_rekap SET $realisasiColumn = $realisasiColumn + 1, status_realisasi = 'selesai', status_pembawaan = 'selesai', status='realisasi', nama_petugas = ? WHERE id_upload = ?";
                $updateStmt = $con->prepare($updateQuery);
                $updateStmt->bind_param("ss", $nama_petugas, $id_upload);

                if ($updateStmt->execute()) {
                    echo json_encode(['success' => true, 'redirectUrl' => 'riwayat.php']);
                } else {
                    echo json_encode(['success' => false, 'error' => 'Terjadi kesalahan dalam memperbarui tabel rekap.']);
                }
            } else {
                echo json_encode(['success' => false, 'error' => 'Terjadi kesalahan dalam menyimpan data bukti PK.']);
            }
        } else {
            echo json_encode(['success' => false, 'error' => 'Terjadi kesalahan dalam mengupload gambar.']);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'File tidak ditemukan atau terjadi kesalahan pada file upload.']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Metode request tidak valid.']);
}
?>
