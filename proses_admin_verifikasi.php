<?php
include 'config.php';

if (!isLoggedIn() || !isAdmin()) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $seller_id = $conn->real_escape_string($_POST['seller_id']);
    $action = $conn->real_escape_string($_POST['action']);

    if ($action == 'approve') {
        $sql = "UPDATE users SET verified = 1 WHERE id = '$seller_id'";
    } else {
        $sql = "DELETE FROM users WHERE id = '$seller_id' AND role = 'seller' AND verified = 0";
    }

    if ($conn->query($sql) === TRUE) {
        $message = $action == 'approve' ? 'Seller berhasil diverifikasi' : 'Seller berhasil ditolak';
        header("Location: admin_verifikasi.php?success=$message");
        exit();
    } else {
        header("Location: admin_verifikasi.php?error=Terjadi kesalahan: " . $conn->error);
        exit();
    }
} else {
    header("Location: admin_verifikasi.php");
    exit();
}
