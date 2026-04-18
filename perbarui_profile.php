<?php
include "koneksimysql.php";
header('Content-Type: application/json');

$response = [
    'result' => 0
];

$email    = $_POST['email'] ?? '';
$nama     = $_POST['nama'] ?? '';
$alamat   = $_POST['alamat'] ?? '';
$kota     = $_POST['kota'] ?? '';
$provinsi = $_POST['provinsi'] ?? '';
$no_hp     = $_POST['no_hp'] ?? '';
$kode_pos  = $_POST['kode_pos'] ?? '';

if (!empty($email) && !empty($nama)) {
    $sql = "UPDATE pengguna 
            SET nama = ?, alamat = ?, kota = ?, provinsi = ?, no_hp = ?, kode_pos = ?
            WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sssssss", $nama, $alamat, $kota, $provinsi, $no_hp, $kode_pos, $email);
        if (mysqli_stmt_execute($stmt)) {
            $response['result'] = 1;
        }
        mysqli_stmt_close($stmt);
    }
}

echo json_encode($response);
mysqli_close($conn);