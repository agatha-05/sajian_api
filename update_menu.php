<?php
include 'config.php';

// Menangkap data dari Android (POST)
$id        = isset($_POST['id']) ? $_POST['id'] : '';
$nama      = isset($_POST['nama_menu']) ? $_POST['nama_menu'] : '';
$deskripsi = isset($_POST['deskripsi']) ? $_POST['deskripsi'] : ''; // Tambahkan ini
$harga     = isset($_POST['harga']) ? $_POST['harga'] : '';
$status    = isset($_POST['status']) ? $_POST['status'] : '';
$foto      = isset($_POST['foto']) ? $_POST['foto'] : ''; 

if(empty($id)) {
    echo json_encode(array('value' => 0, 'message' => 'Gagal: ID Menu tidak diterima server'));
    exit();
}

if (!empty($foto)) {
    // 1. Proses Hapus Foto Lama
    $sql_lama = "SELECT foto FROM menu WHERE id = '$id'";
    $res_lama = mysqli_query($conn, $sql_lama);
    
    if($res_lama && mysqli_num_rows($res_lama) > 0){
        $data_lama = mysqli_fetch_assoc($res_lama);
        $foto_lama = $data_lama['foto'];
        if (!empty($foto_lama) && file_exists("images/" . $foto_lama)) {
            unlink("images/" . $foto_lama);
        }
    }

    // 2. Simpan Foto Baru
    $nama_foto_baru = "IMG_" . rand(100, 999) . "_" . time() . ".jpg";
    $path = "images/" . $nama_foto_baru;
    file_put_contents($path, base64_decode($foto));

    // 3. Update dengan Foto Baru (Sertakan deskripsi)
    $sql = "UPDATE menu SET 
            nama_menu='$nama', 
            deskripsi='$deskripsi', 
            harga='$harga', 
            status='$status', 
            foto='$nama_foto_baru' 
            WHERE id='$id'";
} else {
    // Update tanpa mengubah foto (Sertakan deskripsi)
    $sql = "UPDATE menu SET 
            nama_menu='$nama', 
            deskripsi='$deskripsi', 
            harga='$harga', 
            status='$status' 
            WHERE id='$id'";
}

if (mysqli_query($conn, $sql)) {
    echo json_encode(array('value' => 1, 'message' => 'Berhasil memperbarui data'));
} else {
    echo json_encode(array('value' => 0, 'message' => 'Gagal: ' . mysqli_error($conn)));
}

mysqli_close($conn);
?>