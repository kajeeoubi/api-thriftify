<?php
include "koneksimysql.php";
header('Content-Type: application/json');

$response = ['result' => 0];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_pengguna = $_POST['id_pengguna'] ?? '';
    $id_produk = $_POST['id_produk'] ?? '';
    $jumlah = $_POST['jumlah'] ?? '';

    if (!empty($id_pengguna) && !empty($id_produk) && !empty($jumlah)) {
        $sql = "INSERT INTO keranjang (id_pengguna, id_produk, jumlah) 
                VALUES (?, ?, ?) 
                ON DUPLICATE KEY UPDATE jumlah = jumlah + VALUES(jumlah)";
        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "iii", $id_pengguna, $id_produk, $jumlah);
            if (mysqli_stmt_execute($stmt)) {
                $response['result'] = 1;
            }
            mysqli_stmt_close($stmt);
        }
    }
}

echo json_encode($response);
mysqli_close($conn);
