<?php
include "koneksimysql.php";
header('Content-Type: application/json');

$response = ['result' => 0, 'data' => []];

$id_pengguna = $_GET['id_pengguna'] ?? '';

if (!empty($id_pengguna)) {
    $sql = "SELECT k.id, k.jumlah, p.nama_produk, p.harga, p.gambar, p.berat 
            FROM keranjang k 
            JOIN produk p ON k.id_produk = p.id 
            WHERE k.id_pengguna = ?";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id_pengguna);
        if (mysqli_stmt_execute($stmt)) {
            $result = mysqli_stmt_get_result($stmt);
            while ($row = mysqli_fetch_assoc($result)) {
                $response['data'][] = $row;
            }
            $response['result'] = 1;
        }
        mysqli_stmt_close($stmt);
    }
}

echo json_encode($response);
mysqli_close($conn);