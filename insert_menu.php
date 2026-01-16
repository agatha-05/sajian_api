<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama_menu'];
    $harga = $_POST['harga'];
    $status = $_POST['status'];
    $deskripsi = $_POST['deskripsi'];
    
    // Proses Foto
    $foto_base64 = $_POST['foto']; // String dari Android
    $nama_foto = "menu_" . time() . ".jpg"; // Nama file unik
    $path = "images/" . $nama_foto; // Lokasi simpan

    // Query simpan ke database
    $sql = "INSERT INTO menu (nama_menu, harga, status, deskripsi, foto) VALUES ('$nama', '$harga', '$status', '$deskripsi', '$nama_foto')";

    if (mysqli_query($conn, $sql)) {
        // Jika DB berhasil, simpan file gambarnya ke folder
        file_put_contents($path, base64_decode($foto_base64));
        echo json_encode(array("value" => 1, "message" => "Berhasil menambah menu & foto!"));
    } else {
        echo json_encode(array("value" => 0, "message" => "Gagal: " . mysqli_error($conn)));
    }
}
?>