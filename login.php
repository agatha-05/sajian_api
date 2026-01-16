<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        
        // Verifikasi password yang di-hash
        if (password_verify($password, $row['password'])) {
            $response["value"] = 1;
            $response["message"] = "Login Berhasil!";
            $response["nama"] = $row['nama'];
            $response["email"] = $row['email'];
            echo json_encode($response);
        } else {
            $response["value"] = 0;
            $response["message"] = "Password salah!";
            echo json_encode($response);
        }
    } else {
        $response["value"] = 0;
        $response["message"] = "Email tidak terdaftar!";
        echo json_encode($response);
    }
} else {
    $response["value"] = 0;
    $response["message"] = "Metode tidak diizinkan!";
    echo json_encode($response);
}
?>