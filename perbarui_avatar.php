<?php
include "koneksimysql.php";
header('Content-Type: application/json');

$response = [
    'result' => 0
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    
    if (!empty($email) && !empty($_FILES['avatar'])) {
        $upload_dir = "avatar";
        
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $avatar = $_FILES['avatar'];
        $unique_name = uniqid() . "_" . basename($avatar['name']);
        $upload_path = $upload_dir . "/" . $unique_name;

        if (move_uploaded_file($avatar['tmp_name'], $upload_path)) {
            $sql = "UPDATE pengguna SET avatar = ? WHERE email = ?";
            $stmt = mysqli_prepare($conn, $sql);

            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "ss", $unique_name, $email);
                if (mysqli_stmt_execute($stmt)) {
                    $response['result'] = 1;
                    $response['avatar_url'] = $unique_name;
                }
                mysqli_stmt_close($stmt);
            }
        }
    }
}

echo json_encode($response);
mysqli_close($conn);
