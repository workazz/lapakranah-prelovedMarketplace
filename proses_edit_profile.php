<?php
include 'config.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $nama = $conn->real_escape_string($_POST['nama']);
    $email = $conn->real_escape_string($_POST['email']);
    $no_hp = $conn->real_escape_string($_POST['no_hp']);
    $alamat = $conn->real_escape_string($_POST['alamat']);

    // Check if email already exists for other users
    $check_email = $conn->query("SELECT id FROM users WHERE email = '$email' AND id != '$user_id'");
    if ($check_email->num_rows > 0) {
        header("Location: edit_profile.php?error=Email sudah digunakan oleh user lain");
        exit();
    }

    // Handle file upload
    $foto = $_SESSION['foto']; // Keep current photo by default
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $target_dir = "uploads/";
        $file_extension = strtolower(pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION));
        $foto = "profile_" . time() . "_" . uniqid() . "." . $file_extension;
        $target_file = $target_dir . $foto;

        if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
            // Update session with new photo
            $_SESSION['foto'] = $foto;
        } else {
            header("Location: edit_profile.php?error=Gagal upload foto profil");
            exit();
        }
    }

    // Build SQL query
    $sql = "UPDATE users SET nama = '$nama', email = '$email', no_hp = '$no_hp', alamat = '$alamat', foto = '$foto'";

    // Add bank details if seller
    if (isSeller()) {
        $nama_bank = $conn->real_escape_string($_POST['nama_bank']);
        $no_rekening = $conn->real_escape_string($_POST['no_rekening']);
        $atas_nama = $conn->real_escape_string($_POST['atas_nama']);

        $sql .= ", nama_bank = '$nama_bank', no_rekening = '$no_rekening', atas_nama = '$atas_nama'";
    }

    $sql .= " WHERE id = '$user_id'";

    if ($conn->query($sql) === TRUE) {
        // Update session data
        $_SESSION['nama'] = $nama;
        $_SESSION['email'] = $email;

        header("Location: profile.php?success=Profile berhasil diupdate");
        exit();
    } else {
        header("Location: edit_profile.php?error=Terjadi kesalahan: " . $conn->error);
        exit();
    }
} else {
    header("Location: edit_profile.php");
    exit();
}
