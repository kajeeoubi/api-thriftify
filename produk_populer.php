<?php
include "koneksimysql.php";
header('Content-Type: application/json');

$response = [];

$sql = "SELECT 
            p.id, 
            p.nama_produk, 
            k.nama_kategori,
            p.deskripsi,
            p.harga, 
            p.stok,
            p.berat, 
            p.gambar,
            p.viewer
        FROM produk p
        LEFT JOIN kategori k ON p.id_kategori = k.id
        ORDER BY p.viewer DESC
        LIMIT 6";

$result = mysqli_query($conn, $sql);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $row['gambar'] = !empty($row['gambar']) ? $row['gambar'] : 'default.png';
        $response[] = $row;
    }
}

echo json_encode($response);

mysqli_close($conn);
