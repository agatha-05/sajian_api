<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $no_telepon = $_POST['no_telepon'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Enkripsi password

    // Cek apakah email sudah terdaftar
    $sqlCheck = "SELECT * FROM users WHERE email = '$email'";
    $check = mysqli_query($conn, $sqlCheck);

    if (mysqli_num_rows($check) > 0) {
        $response["value"] = 0;
        $response["message"] = "Email sudah terdaftar!";
        echo json_encode($response);
    } else {
        $sql = "INSERT INTO users (nama, email, no_telepon, password) VALUES ('$nama', '$email', '$no_telepon', '$password')";
        if (mysqli_query($conn, $sql)) {
            $response["value"] = 1;
            $response["message"] = "Registrasi Berhasil!";
            echo json_encode($response);
        } else {
            $response["value"] = 0;
            $response["message"] = "Gagal registrasi: " . mysqli_error($conn);
            echo json_encode($response);
        }
    }
} else {
    $response["value"] = 0;
    $response["message"] = "Metode tidak diizinkan!";
    echo json_encode($response);
}
?>