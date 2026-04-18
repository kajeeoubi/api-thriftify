<?php
include "koneksimysql.php";
header('Content-Type: application/json');

$response = array();
$id_pengguna = $_GET['id_pengguna'] ?? 0;

if ($id_pengguna > 0) {
    $sql = "SELECT p.*, 
            (SELECT COUNT(*) FROM detail_pesanan dp WHERE dp.id_pesanan = p.id) as total_item 
            FROM pesanan p 
            WHERE p.id_pengguna = ? 
            ORDER BY p.dibuat_pada DESC";
            
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_pengguna);
    mysqli_stmt_execute($stmt);

    mysqli_stmt_store_result($stmt);
    $meta = mysqli_stmt_result_metadata($stmt);
    $fields = array();
    $row = array();

    while ($field = mysqli_fetch_field($meta)) {
        $fields[] = &$row[$field->name];
    }
    call_user_func_array(array($stmt, 'bind_result'), $fields);

    $data = array();
    while (mysqli_stmt_fetch($stmt)) {
        $row_assoc = array();
        foreach ($row as $key => $val) {
            $row_assoc[$key] = $val;
        }
        $total_item = $row_assoc['total_item'];
        $total_produk = $total_item . " produk";

        $data[] = array(
            'id' => $row_assoc['id'],
            'status' => ucfirst($row_assoc['status']),
            'dibuat_pada' => date('d/m/Y H:i', strtotime($row_assoc['dibuat_pada'])),
            'alamat_lengkap' => $row_assoc['alamat_lengkap'],
            'total_produk' => $total_produk,
            'total_bayar' => floatval($row_assoc['total_bayar'])
        );
    }

    if (count($data) > 0) {
        $response['result'] = 1;
        $response['data'] = $data;
    } else {
        $response['result'] = 0;
        $response['message'] = "Belum ada pesanan";
    }
    mysqli_stmt_close($stmt);
} else {
    $response['result'] = 0;
    $response['message'] = "ID pengguna tidak valid";
}

echo json_encode($response);
mysqli_close($conn);
