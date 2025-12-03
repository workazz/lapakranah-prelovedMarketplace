<?php
include 'config.php';

if (!isLoggedIn() || !isAdmin()) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $withdraw_id = $conn->real_escape_string($_POST['withdraw_id']);
    $seller_id = $conn->real_escape_string($_POST['seller_id']);
    $jumlah = $conn->real_escape_string($_POST['jumlah']);
    $action = $conn->real_escape_string($_POST['action']);

    if ($action == 'approve') {
        $sql = "UPDATE withdrawals SET status = 'approved' WHERE id = '$withdraw_id'";

        if ($conn->query($sql) === TRUE) {
            header("Location: admin_withdraw.php?success=Withdraw berhasil disetujui");
            exit();
        } else {
            header("Location: admin_withdraw.php?error=Terjadi kesalahan: " . $conn->error);
            exit();
        }
    } elseif ($action == 'reject') {
        // Return balance to seller and update withdrawal status
        $conn->begin_transaction();

        try {
            $update_withdraw = "UPDATE withdrawals SET status = 'rejected' WHERE id = '$withdraw_id'";
            $conn->query($update_withdraw);

            $return_balance = "UPDATE users SET saldo = saldo + $jumlah WHERE id = '$seller_id'";
            $conn->query($return_balance);

            $conn->commit();

            header("Location: admin_withdraw.php?success=Withdraw berhasil ditolak. Saldo dikembalikan ke seller.");
            exit();
        } catch (Exception $e) {
            $conn->rollback();
            header("Location: admin_withdraw.php?error=Terjadi kesalahan: " . $e->getMessage());
            exit();
        }
    }
} else {
    header("Location: admin_withdraw.php");
    exit();
}
