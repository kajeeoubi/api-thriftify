<?php
include "koneksimysql.php";
header('Content-Type: application/json');

$response = ['result' => 0, 'message' => '', 'data' => null];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_pengguna = $_POST['id_pengguna'] ?? '';
    $nama_penerima = $_POST['nama_penerima'] ?? '';
    $alamat_lengkap = $_POST['alamat_lengkap'] ?? '';
    $no_hp = $_POST['no_hp'] ?? '';
    $kurir = $_POST['kurir'] ?? '';
    $layanan_kurir = $_POST['layanan_kurir'] ?? '';
    $biaya_ongkir = $_POST['biaya_ongkir'] ?? '';
    $total_harga_produk = $_POST['total_harga_produk'] ?? '';
    $total_bayar = $_POST['total_bayar'] ?? '';
    $metode_bayar = $_POST['metode_bayar'] ?? 'transfer';
    $produk_json = $_POST['produk'] ?? '';

    if (
        $id_pengguna && $nama_penerima && $alamat_lengkap &&
        $no_hp && $kurir && $layanan_kurir &&
        is_numeric($biaya_ongkir) && is_numeric($total_bayar) &&
        !empty($produk_json)
    ) {
        mysqli_begin_transaction($conn);

        try {
            $status = ($metode_bayar === 'cod') ? 'diproses' : 'menunggu';
            $stmt = mysqli_prepare($conn, "INSERT INTO pesanan (
                id_pengguna, total_harga_produk, biaya_ongkir, total_bayar,
                kurir, layanan_kurir,
                nama_penerima, alamat_lengkap, no_hp, metode_bayar, status
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param(
                $stmt,
                "idddsssssss",
                $id_pengguna,
                $total_harga_produk,
                $biaya_ongkir,
                $total_bayar,
                $kurir,
                $layanan_kurir,
                $nama_penerima,
                $alamat_lengkap,
                $no_hp,
                $metode_bayar,
                $status
            );
            mysqli_stmt_execute($stmt);
            $id_pesanan = mysqli_insert_id($conn);
            mysqli_stmt_close($stmt);

            $produk_arr = json_decode($produk_json, true);
            if (!is_array($produk_arr) || count($produk_arr) == 0) {
                throw new Exception("Data produk tidak valid.");
            }
            foreach ($produk_arr as $item) {
                $id_produk = $item['id_produk'];
                $jumlah = $item['jumlah'];
                $harga_satuan = $item['harga'];
                $subtotal = $item['subtotal'];

                $stmt2 = mysqli_prepare($conn, "INSERT INTO detail_pesanan (id_pesanan, id_produk, jumlah, harga_satuan, subtotal) VALUES (?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt2, "iiidd", $id_pesanan, $id_produk, $jumlah, $harga_satuan, $subtotal);
                mysqli_stmt_execute($stmt2);
                mysqli_stmt_close($stmt2);

                // Update stok dan terjual
                $stmt3 = mysqli_prepare($conn, "UPDATE produk SET stok = stok - ?, terjual = terjual + ? WHERE id = ?");
                mysqli_stmt_bind_param($stmt3, "iii", $jumlah, $jumlah, $id_produk);
                mysqli_stmt_execute($stmt3);
                mysqli_stmt_close($stmt3);
            }

            mysqli_commit($conn);
            $response['result'] = 1;
            $response['message'] = "Pesanan berhasil dibuat.";
            $response['data'] = ['id_pesanan' => $id_pesanan];
        } catch (Exception $e) {
            mysqli_rollback($conn);
            $response['message'] = $e->getMessage();
        }
    } else {
        $response['message'] = "Parameter gagal.";
    }
} else {
    $response['message'] = "Metode tidak diizinkan.";
}

echo json_encode($response);
mysqli_close($conn);
