<?php
include "koneksimysql.php";
header('Content-Type: application/json');

$response = ['result' => 0];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $jumlah = $_POST['jumlah'] ?? '';

    if (!empty($id) && !empty($jumlah)) {
        $cek = mysqli_prepare($conn, "SELECT jumlah FROM keranjang WHERE id = ?");
        mysqli_stmt_bind_param($cek, "i", $id);
        mysqli_stmt_execute($cek);
        $result = mysqli_stmt_get_result($cek);
        $row = mysqli_fetch_assoc($result);
        mysqli_stmt_close($cek);

        if ($row && $row['jumlah'] > $jumlah) {
            $stmt = mysqli_prepare($conn, "UPDATE keranjang SET jumlah = jumlah - ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "ii", $jumlah, $id);
            if (mysqli_stmt_execute($stmt)) {
                $response['result'] = 1;
            }
            mysqli_stmt_close($stmt);
        } else {
            $del = mysqli_prepare($conn, "DELETE FROM keranjang WHERE id = ?");
            mysqli_stmt_bind_param($del, "i", $id);
            if (mysqli_stmt_execute($del)) {
                $response['result'] = 1;
            }
            mysqli_stmt_close($del);
        }
    }
}

echo json_encode($response);
mysqli_close($conn);
