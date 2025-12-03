<?php
session_start();
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'lapak_ranah';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

function isAdmin()
{
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function isSeller()
{
    return isset($_SESSION['role']) && $_SESSION['role'] === 'seller';
}

function isBuyer()
{
    return isset($_SESSION['role']) && $_SESSION['role'] === 'buyer';
}
