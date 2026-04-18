<?php
include "koneksimysql.php";
header('Content-Type: application/json');

$response = ['result' => 0];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $jumlah = $_POST['jumlah'] ?? '';

    if (!empty($id) && !empty($jumlah)) {
        $stmt = mysqli_prepare($conn, "UPDATE keranjang SET jumlah = jumlah + ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "ii", $jumlah, $id);
        if (mysqli_stmt_execute($stmt)) {
            $response['result'] = 1;
        }
        mysqli_stmt_close($stmt);
    }
}

echo json_encode($response);
mysqli_close($conn);
