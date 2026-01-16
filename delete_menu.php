<?php
include 'config.php';

// Menghilangkan potensi spasi/output yang tidak sengaja muncul sebelumnya
ob_clean(); 

if (isset($_POST['id'])) {
    $id = $_POST['id'];

    // 1. Hapus file fisik gambar terlebih dahulu
    $res = mysqli_query($conn, "SELECT foto FROM menu WHERE id='$id'");
    $data = mysqli_fetch_assoc($res);
    if ($data && $data['foto'] != 'default.jpg') {
        $path = "images/" . $data['foto'];
        if (file_exists($path)) {
            unlink($path);
        }
    }

    // 2. Hapus data dari database
    $sql = "DELETE FROM menu WHERE id='$id'";
    if (mysqli_query($conn, $sql)) {
        echo "success"; // Kirim teks sederhana saja
    } else {
        echo "error";
    }
} else {
    echo "invalid_id";
}

mysqli_close($conn);
?>