<?php
include 'config.php';

// Pastikan variabel 'id' sesuai dengan yang dikirim dari Android
$id = isset($_GET['id']) ? $_GET['id'] : '';

$sql = "SELECT * FROM menu WHERE id = '$id'";
$query = mysqli_query($conn, $sql);

if ($query && mysqli_num_rows($query) > 0) {
    $data = mysqli_fetch_assoc($query);
    echo json_encode($data);
} else {
    // Kirim objek kosong jika tidak ditemukan agar Android tidak error
    echo json_encode(array('nama_menu' => 'Tidak ditemukan', 'harga' => '0'));
}
?>