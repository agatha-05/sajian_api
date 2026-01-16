<?php
include 'config.php';

// Pastikan kolom 'deskripsi' dipanggil dalam query
$sql = "SELECT id, nama_menu, deskripsi, harga, status, foto FROM menu ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
$response = array();

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $temp = array();
        $temp['id'] = $row['id'];
        $temp['nama_menu'] = $row['nama_menu'];
        $temp['deskripsi'] = $row['deskripsi']; // Ini harus ada
        $temp['harga'] = $row['harga'];
        $temp['status'] = $row['status'];
        $temp['foto'] = $row['foto'];
        array_push($response, $temp);
    }
    header('Content-Type: application/json');
    echo json_encode($response);
} else {
    echo json_encode(array());
}
mysqli_close($conn);
?>