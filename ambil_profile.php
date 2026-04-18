<?php
include "koneksimysql.php";
header('Content-Type: application/json');

$email = $_GET['email'] ?? '';

$response = [
    'result' => 0,
    'data' => []
];

if (!empty($email)) {
    $sql = "SELECT id, email, nama, alamat, kota, provinsi, kode_pos, no_hp, avatar FROM pengguna WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);

        mysqli_stmt_bind_result($stmt, $db_id, $db_email, $db_nama, $db_alamat, $db_kota, $db_provinsi, $db_kode_pos, $db_no_hp, $db_avatar);

        if (mysqli_stmt_fetch($stmt)) {
            $response['result'] = 1;
            $response['data'] = [
                'id' => $db_id,
                'email' => $db_email,
                'nama' => $db_nama,
                'alamat' => $db_alamat,
                'kota' => $db_kota,
                'provinsi' => $db_provinsi,
                'kode_pos' => $db_kode_pos,
                'no_hp' => $db_no_hp,
                'avatar' => $db_avatar
            ];
        }

        mysqli_stmt_close($stmt);
    }
}

echo json_encode($response);
mysqli_close($conn);