<?php
include "koneksimysql.php";
header('Content-Type: application/json');

$response = ['result' => 0];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';

    if (!empty($id)) {
        $stmt = mysqli_prepare($conn, "DELETE FROM keranjang WHERE id = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "i", $id);
            if (mysqli_stmt_execute($stmt)) {
                $response['result'] = 1;
            }
            mysqli_stmt_close($stmt);
        }
    }
}

echo json_encode($response);
mysqli_close($conn);
