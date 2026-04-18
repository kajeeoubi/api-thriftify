<?php
include "koneksimysql.php";
header('Content-Type: application/json');

$response = [
    'result' => 0,
    'data' => []
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!empty($email) && !empty($password)) {
        $sql = "SELECT id, nama, email, kata_sandi, status FROM pengguna WHERE email = ?";
        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);
            mysqli_stmt_bind_result($stmt, $id, $nama, $email_db, $password_hash, $status);

            if (mysqli_stmt_num_rows($stmt) > 0 && mysqli_stmt_fetch($stmt)) {
                if (password_verify($password, $password_hash) && (int)$status === 1) {
                    $response['result'] = 1;
                    $response['data'] = [
                        'id' => $id,
                        'nama' => $nama,
                        'email' => $email_db,
                        'status' => (int)$status
                    ];
                }
            }

            mysqli_stmt_close($stmt);
        }
    }
}

echo json_encode($response);
mysqli_close($conn);
