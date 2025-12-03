<?php
include 'config.php';

if (!isLoggedIn() || !isSeller()) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];

    // Check seller balance
    $user_sql = "SELECT saldo, nama_bank, no_rekening, atas_nama FROM users WHERE id = '$user_id'";
    $user_result = $conn->query($user_sql);
    $user = $user_result->fetch_assoc();

    if ($user['saldo'] < 100000) {
        header("Location: saldo.php?error=Saldo tidak mencukupi untuk withdraw (minimal Rp 100.000)");
        exit();
    }

    // Check if bank details are filled
    if (empty($user['nama_bank']) || empty($user['no_rekening']) || empty($user['atas_nama'])) {
        header("Location: profile.php?error=Harap lengkapi data rekening bank terlebih dahulu");
        exit();
    }

    // Create withdrawal request
    $jumlah = $user['saldo'];
    $sql = "INSERT INTO withdrawals (seller_id, jumlah, status) VALUES ('$user_id', '$jumlah', 'pending')";

    if ($conn->query($sql) === TRUE) {
        // Deduct balance from seller
        $update_sql = "UPDATE users SET saldo = 0 WHERE id = '$user_id'";
        $conn->query($update_sql);

        header("Location: saldo.php?success=Request withdraw berhasil dikirim. Menunggu konfirmasi admin.");
        exit();
    } else {
        header("Location: saldo.php?error=Terjadi kesalahan: " . $conn->error);
        exit();
    }
} else {
    header("Location: saldo.php");
    exit();
}
