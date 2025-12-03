<?php
include 'config.php';

if (!isLoggedIn() || !isAdmin()) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_id = $conn->real_escape_string($_POST['order_id']);
    $action = $conn->real_escape_string($_POST['action']);

    if ($action == 'reject') {
        // Update order status to cancelled
        $sql = "UPDATE orders SET status = 'cancelled' WHERE id = '$order_id'";

        if ($conn->query($sql) === TRUE) {
            header("Location: admin_pesanan.php?success=Pesanan berhasil ditolak");
            exit();
        } else {
            header("Location: admin_pesanan.php?error=Terjadi kesalahan: " . $conn->error);
            exit();
        }
    } else {
        header("Location: admin_pesanan.php");
        exit();
    }
} else {
    header("Location: admin_pesanan.php");
    exit();
}
