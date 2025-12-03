<?php
include 'config.php';

if (!isLoggedIn() || !isBuyer()) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $buyer_id = $_SESSION['user_id'];
    $product_id = $conn->real_escape_string($_POST['product_id']);
    $quantity = $conn->real_escape_string($_POST['quantity']);
    $total_harga = $conn->real_escape_string($_POST['total_harga']) * $quantity;

    // Check if uploads directory exists
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true);
    }

    // Handle file upload
    $bukti_bayar = '';
    if (isset($_FILES['bukti_bayar']) && $_FILES['bukti_bayar']['error'] == 0) {
        // Check file size (max 5MB)
        if ($_FILES['bukti_bayar']['size'] > 5000000) {
            header("Location: beli.php?id=$product_id&error=Ukuran file terlalu besar. Maksimal 5MB");
            exit();
        }

        // Check file type
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $file_extension = strtolower(pathinfo($_FILES["bukti_bayar"]["name"], PATHINFO_EXTENSION));

        if (!in_array($file_extension, $allowed_types)) {
            header("Location: beli.php?id=$product_id&error=Format file tidak didukung. Gunakan JPG, JPEG, PNG, GIF, atau WebP");
            exit();
        }

        // Generate unique filename
        $bukti_bayar = "bukti_" . time() . "_" . uniqid() . "." . $file_extension;
        $target_file = $target_dir . $bukti_bayar;

        if (move_uploaded_file($_FILES["bukti_bayar"]["tmp_name"], $target_file)) {
            // File uploaded successfully
        } else {
            header("Location: beli.php?id=$product_id&error=Gagal upload bukti bayar. Pastikan folder uploads ada dan writable");
            exit();
        }
    } else {
        // Check upload error
        $upload_error = $_FILES['bukti_bayar']['error'] ?? 'Unknown error';
        $error_messages = [
            UPLOAD_ERR_INI_SIZE => 'File terlalu besar',
            UPLOAD_ERR_FORM_SIZE => 'File terlalu besar',
            UPLOAD_ERR_PARTIAL => 'File hanya terupload sebagian',
            UPLOAD_ERR_NO_FILE => 'Tidak ada file yang dipilih',
            UPLOAD_ERR_NO_TMP_DIR => 'Folder temporary tidak ada',
            UPLOAD_ERR_CANT_WRITE => 'Gagal menulis file',
            UPLOAD_ERR_EXTENSION => 'Upload dihentikan oleh extension'
        ];

        $error_message = $error_messages[$upload_error] ?? "Error upload: $upload_error";
        header("Location: beli.php?id=$product_id&error=$error_message");
        exit();
    }

    // Insert order
    $sql = "INSERT INTO orders (buyer_id, product_id, quantity, total_harga, bukti_bayar, status) 
            VALUES ('$buyer_id', '$product_id', '$quantity', '$total_harga', '$bukti_bayar', 'pending')";

    if ($conn->query($sql) === TRUE) {
        // Redirect back to beli.php with success message
        header("Location: beli.php?id=$product_id&success=Pesanan berhasil dibuat! Menunggu konfirmasi admin.");
        exit();
    } else {
        // Delete uploaded file if database insert failed
        if (!empty($bukti_bayar) && file_exists($target_dir . $bukti_bayar)) {
            unlink($target_dir . $bukti_bayar);
        }
        header("Location: beli.php?id=$product_id&error=Terjadi kesalahan: " . $conn->error);
        exit();
    }
} else {
    header("Location: produk.php");
    exit();
}
