<?php
include 'config.php';
header('Content-Type: application/json');

$id = 1;
$nama = $_POST['nama'];
$email = $_POST['email'];
$telepon = $_POST['telepon'];
$foto_base64 = $_POST['foto']; // Terima data gambar

$sql = "UPDATE users SET nama='$nama', email='$email', no_telepon='$telepon' WHERE id='$id'";

// Jika ada foto baru yang diunggah
if (!empty($foto_base64)) {
    $nama_file = "user_" . $id . "_" . time() . ".jpg";
    $path = "images/" . $nama_file;
    
    // Simpan file ke folder images
    if (file_put_contents($path, base64_decode($foto_base64))) {
        // Update nama file di database
        mysqli_query($conn, "UPDATE users SET foto='$nama_file' WHERE id='$id'");
    }
}

if (mysqli_query($conn, $sql)) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "message" => mysqli_error($conn)]);
}
?>