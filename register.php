<?php
include "koneksimysql.php";
header('Content-Type: application/json');

$response = [
    'result' => 0
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = $_POST['nama'] ?? '';
    $email    = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!empty($nama) && !empty($email) && !empty($password)) {
        if (filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($password) >= 6) {
            $check = mysqli_prepare($conn, "SELECT id FROM pengguna WHERE email = ?");
            
            if ($check) {
                mysqli_stmt_bind_param($check, "s", $email);
                mysqli_stmt_execute($check);
                mysqli_stmt_store_result($check);

                if (mysqli_stmt_num_rows($check) === 0) {
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                    $sql = "INSERT INTO pengguna (nama, email, kata_sandi, status) VALUES (?, ?, ?, 1)";
                    $stmt = mysqli_prepare($conn, $sql);

                    if ($stmt) {
                        mysqli_stmt_bind_param($stmt, "sss", $nama, $email, $hashedPassword);
                        if (mysqli_stmt_execute($stmt)) {
                            $response['result'] = 1;
                        }
                        mysqli_stmt_close($stmt);
                    }
                }

                mysqli_stmt_close($check);
            }
        }
    }
}

echo json_encode($response);

mysqli_close($conn);