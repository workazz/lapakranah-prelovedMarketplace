<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $conn->real_escape_string($_POST['password']);

    $sql = "SELECT * FROM users WHERE email = '$email' AND password = '$password'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();

        // Check if seller is verified
        if ($user['role'] == 'seller' && !$user['verified']) {
            header("Location: login.php?error=Akun seller menunggu verifikasi admin");
            exit();
        }

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['foto'] = $user['foto'];

        // Redirect based on role
        if ($user['role'] == 'admin') {
            header("Location: admin_dashboard.php");
        } elseif ($user['role'] == 'seller') {
            header("Location: seller_dashboard.php");
        } else {
            header("Location: index.php");
        }
        exit();
    } else {
        header("Location: login.php?error=Email atau password salah");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
