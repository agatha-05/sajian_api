<?php
include 'config.php';
header('Content-Type: application/json');

$id_user = 1; 
$sql = "SELECT nama, email, no_telepon, foto FROM users WHERE id = '$id_user'";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    echo json_encode([
        "nama" => $row['nama'],
        "email" => $row['email'],
        "telepon" => $row['no_telepon'],
        "foto" => $row['foto'] // Mengirim nama file foto
    ]);
}
mysqli_close($conn);
?>