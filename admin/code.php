<?php
session_start();
include("includes/db.php");

if (isset($_POST['registerbtn'])) { 
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirmpassword = $_POST['confirmpassword'];
    $role = $_POST['role']; // Ambil nilai role dari form

    if ($password === $confirmpassword) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Cek nilai role, simpan ke tabel sesuai pilihan
        if ($role === "admin") {
            $query = "INSERT INTO tbl_admin (username, email, password) VALUES ('$username', '$email', '$hashed_password')";
        } else {
            $query = "INSERT INTO tbl_user (username, email, password, role) VALUES ('$username', '$email', '$hashed_password', '$role')";
        }

        $query_run = mysqli_query($connect, $query);

        if ($query_run) {
            $_SESSION['success'] = "Berhasil ditambahkan";
            header('Location: register.php');
            exit(0);
        } else {
            $_SESSION['status'] = "Profile Not Added: " . mysqli_error($connect);
            header('Location: register.php');
            exit(0);
        }
    } else {
        $_SESSION['status'] = "Password and Confirm Password Does Not Match";
        header('Location: register.php');
        exit(0);
    }
}
?>
