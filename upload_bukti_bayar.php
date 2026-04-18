<?php
include "koneksimysql.php";
header('Content-Type: application/json');

$response = array();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_pesanan = $_POST['id_pesanan'] ?? '';

    if (empty($id_pesanan)) {
        $response['result'] = 0;
        $response['data'] = null;
    } else if (!isset($_FILES['bukti_bayar'])) {
        $response['result'] = 0;
        $response['data'] = null;
    } else {
        $file = $_FILES['bukti_bayar'];
        $upload_dir = "bukti_bayar/";
        
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'bukti_bayar_' . $id_pesanan . '_' . time() . '.' . $extension;
        $target_path = $upload_dir . $filename;

        if (move_uploaded_file($file['tmp_name'], $target_path)) {
            $sql = "UPDATE pesanan SET bukti_bayar = ?, status = 'diproses' WHERE id = ?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "si", $filename, $id_pesanan);
            
            if (mysqli_stmt_execute($stmt)) {
                $response['result'] = 1;
                $response['data'] = array('bukti_bayar' => 'bukti_bayar/' . $filename);
            } else {
                unlink($target_path);
                $response['result'] = 0;
                $response['data'] = null;
            }
            mysqli_stmt_close($stmt);
        } else {
            $response['result'] = 0;
            $response['data'] = null;
        }
    }
} else {
    $response['result'] = 0;
    $response['data'] = null;
}

echo json_encode($response);
mysqli_close($conn);
?>