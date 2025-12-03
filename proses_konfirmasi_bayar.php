<?php
include 'config.php';

if (!isLoggedIn() || !isAdmin()) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_id = $conn->real_escape_string($_POST['order_id']);
    $seller_id = $conn->real_escape_string($_POST['seller_id']);
    $total_harga = $conn->real_escape_string($_POST['total_harga']);

    // Calculate amounts (seller gets 95%, admin gets 5%)
    $seller_amount = $total_harga * 0.95;
    $admin_amount = $total_harga * 0.05;

    // Start transaction
    $conn->begin_transaction();

    try {
        // Update order status
        $update_order = "UPDATE orders SET status = 'paid' WHERE id = '$order_id'";
        $conn->query($update_order);

        // Update product status to sold
        $get_product = "SELECT product_id FROM orders WHERE id = '$order_id'";
        $product_result = $conn->query($get_product);
        $product = $product_result->fetch_assoc();

        $update_product = "UPDATE products SET status = 'sold' WHERE id = '{$product['product_id']}'";
        $conn->query($update_product);

        // Add 95% to seller balance
        $update_seller = "UPDATE users SET saldo = saldo + $seller_amount WHERE id = '$seller_id'";
        $conn->query($update_seller);

        // Add 5% to admin balance
        $update_admin = "UPDATE users SET saldo_admin = saldo_admin + $admin_amount WHERE role = 'admin'";
        $conn->query($update_admin);

        $conn->commit();

        header("Location: admin_pesanan.php?success=Pembayaran berhasil dikonfirmasi. Seller menerima 95%, admin 5%.");
        exit();
    } catch (Exception $e) {
        $conn->rollback();
        header("Location: admin_pesanan.php?error=Terjadi kesalahan: " . $e->getMessage());
        exit();
    }
} else {
    header("Location: admin_pesanan.php");
    exit();
}
