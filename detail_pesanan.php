<?php
include "koneksimysql.php";
header('Content-Type: application/json');

$response = array();
$id_pesanan = $_GET['id_pesanan'] ?? 0;

if ($id_pesanan > 0) {
    $sql_pesanan = "SELECT
                        p.id,
                        p.status,
                        p.dibuat_pada,
                        p.nama_penerima,
                        p.no_hp,
                        p.alamat_lengkap,
                        p.kurir,
                        p.layanan_kurir,
                        p.biaya_ongkir,
                        p.total_bayar,
                        p.total_harga_produk,
                        p.metode_bayar,
                        p.bukti_bayar
                    FROM
                        pesanan p
                    WHERE
                        p.id = ?";

    $stmt_pesanan = mysqli_prepare($conn, $sql_pesanan);
    if ($stmt_pesanan) {
        mysqli_stmt_bind_param($stmt_pesanan, "i", $id_pesanan);
        mysqli_stmt_execute($stmt_pesanan);

        mysqli_stmt_store_result($stmt_pesanan);
        $meta = mysqli_stmt_result_metadata($stmt_pesanan);
        $fields = array();
        $row = array();
        while ($field = mysqli_fetch_field($meta)) {
            $fields[] = &$row[$field->name];
        }
        call_user_func_array(array($stmt_pesanan, 'bind_result'), $fields);

        $detail_pesanan = null;
        if (mysqli_stmt_fetch($stmt_pesanan)) {
            $detail_pesanan = array();
            foreach ($row as $key => $val) {
                $detail_pesanan[$key] = $val;
            }
        }

        if ($detail_pesanan) {
            $sql_produk = "SELECT
                                dp.jumlah,
                                dp.harga_satuan,
                                dp.subtotal,
                                pr.nama_produk
                            FROM
                                detail_pesanan dp
                            JOIN
                                produk pr ON dp.id_produk = pr.id
                            WHERE
                                dp.id_pesanan = ?";

            $stmt_produk = mysqli_prepare($conn, $sql_produk);
            if ($stmt_produk) {
                mysqli_stmt_bind_param($stmt_produk, "i", $id_pesanan);
                mysqli_stmt_execute($stmt_produk);

                mysqli_stmt_store_result($stmt_produk);
                $meta_produk = mysqli_stmt_result_metadata($stmt_produk);
                $fields_produk = array();
                $row_produk = array();
                while ($field = mysqli_fetch_field($meta_produk)) {
                    $fields_produk[] = &$row_produk[$field->name];
                }
                call_user_func_array(array($stmt_produk, 'bind_result'), $fields_produk);

                $daftar_produk = array();
                while (mysqli_stmt_fetch($stmt_produk)) {
                    $produk_assoc = array();
                    foreach ($row_produk as $key => $val) {
                        $produk_assoc[$key] = $val;
                    }
                    $daftar_produk[] = array(
                        'nama_produk' => $produk_assoc['nama_produk'],
                        'jumlah' => $produk_assoc['jumlah'],
                        'harga_satuan' => floatval($produk_assoc['harga_satuan']),
                        'subtotal' => floatval($produk_assoc['subtotal'])
                    );
                }
                mysqli_stmt_close($stmt_produk);
            } else {
                $daftar_produk = array();
            }

            $tanggal_formatted = date('d/m/Y H:i', strtotime($detail_pesanan['dibuat_pada']));

            $response['result'] = 1;
            $response['data'] = array(
                'id_pesanan' => $detail_pesanan['id'],
                'status_pesanan' => ucfirst($detail_pesanan['status']),
                'tanggal_pesanan' => $tanggal_formatted,
                'nama_penerima' => $detail_pesanan['nama_penerima'],
                'no_hp_penerima' => $detail_pesanan['no_hp'],
                'alamat_lengkap_penerima' => $detail_pesanan['alamat_lengkap'],
                'kurir' => $detail_pesanan['kurir'],
                'layanan_kurir' => $detail_pesanan['layanan_kurir'],
                'biaya_ongkir' => floatval($detail_pesanan['biaya_ongkir']),
                'total_harga_produk' => floatval($detail_pesanan['total_harga_produk']),
                'total_bayar' => floatval($detail_pesanan['total_bayar']),
                'metode_bayar' => $detail_pesanan['metode_bayar'],
                'bukti_bayar' => !empty($detail_pesanan['bukti_bayar']) ? $detail_pesanan['bukti_bayar'] : '',
                'daftar_produk' => $daftar_produk
            );
        } else {
            $response['result'] = 0;
            $response['message'] = "Pesanan tidak ditemukan.";
        }
        mysqli_stmt_close($stmt_pesanan);
    } else {
        $response['result'] = 0;
        $response['message'] = "Query pesanan gagal.";
    }
} else {
    $response['result'] = 0;
    $response['message'] = "ID Pesanan tidak valid.";
}

echo json_encode($response);
mysqli_close($conn);
?>