<?php
include 'config.php';

$id = $_GET['id']; // Mengambil ID dari intent Android
$sql = "SELECT * FROM menu WHERE id = '$id'";
$result = mysqli_query($conn, $sql);

if ($row = mysqli_fetch_assoc($result)) {
    echo json_encode($row);
} else {
    echo json_encode(["error" => "Menu tidak ditemukan"]);
}
mysqli_close($conn);
?>