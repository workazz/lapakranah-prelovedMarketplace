<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $conn->real_escape_string($_POST['nama']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $conn->real_escape_string($_POST['password']); // Plain text
    $no_hp = $conn->real_escape_string($_POST['no_hp']);
    $alamat = $conn->real_escape_string($_POST['alamat']);
    $role = $conn->real_escape_string($_POST['role']);

    // Check if email already exists
    $check_email = $conn->query("SELECT id FROM users WHERE email = '$email'");
    if ($check_email->num_rows > 0) {
        header("Location: register.php?error=Email sudah terdaftar");
        exit();
    }

    // Auto verify for buyer, need admin verification for seller
    $verified = $role == 'buyer' ? 1 : 0;

    $sql = "INSERT INTO users (nama, email, password, role, verified, no_hp, alamat) 
            VALUES ('$nama', '$email', '$password', '$role', '$verified', '$no_hp', '$alamat')";

    if ($conn->query($sql) === TRUE) {
        header("Location: login.php?success=Registrasi berhasil. " . ($role == 'seller' ? 'Menunggu verifikasi admin.' : ''));
        exit();
    } else {
        header("Location: register.php?error=Terjadi kesalahan: " . $conn->error);
        exit();
    }
} else {
    header("Location: register.php");
    exit();
}
