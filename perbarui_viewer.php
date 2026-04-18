<?php
include "koneksimysql.php";
header('Content-Type: application/json');

$response = [
    'result' => 0
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_produk = $_POST['id'] ?? '';

    if (!empty($id_produk)) {
        $sql = "UPDATE produk SET viewer = viewer + 1 WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $id_produk);
            if (mysqli_stmt_execute($stmt)) {
                $response['result'] = 1;
            }
            mysqli_stmt_close($stmt);
        }
    }
}

echo json_encode($response);

mysqli_close($conn);
