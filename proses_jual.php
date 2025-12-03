<?php
include 'config.php';

if (!isLoggedIn() || !isSeller()) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $seller_id = $_SESSION['user_id'];
    $nama = $conn->real_escape_string($_POST['nama']);
    $deskripsi = $conn->real_escape_string($_POST['deskripsi']);
    $harga = $conn->real_escape_string($_POST['harga']);
    $kategori = $conn->real_escape_string($_POST['kategori']);

    // Handle file upload
    $foto = 'default_product.jpg';
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $target_dir = "uploads/";
        $file_extension = strtolower(pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION));
        $foto = "product_" . time() . "_" . uniqid() . "." . $file_extension;
        $target_file = $target_dir . $foto;

        if (!move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
            header("Location: jual.php?error=Gagal upload foto produk");
            exit();
        }
    }

    $sql = "INSERT INTO products (seller_id, nama, deskripsi, harga, kategori, foto, status) 
            VALUES ('$seller_id', '$nama', '$deskripsi', '$harga', '$kategori', '$foto', 'available')";

    if ($conn->query($sql) === TRUE) {
        header("Location: jual.php?success=Produk berhasil ditambahkan");
        exit();
    } else {
        header("Location: jual.php?error=Terjadi kesalahan: " . $conn->error);
        exit();
    }
} else {
    header("Location: jual.php");
    exit();
}
