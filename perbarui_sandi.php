<?php
include "koneksimysql.php";

header('Content-Type: application/json');

$response = array("result" => 0, "msg" => "Terjadi kesalahan");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $sandi_lama = $_POST['sandi_lama'] ?? '';
    $sandi_baru = $_POST['sandi_baru'] ?? '';

    if (!empty($email) && !empty($sandi_lama) && !empty($sandi_baru)) {
        $stmt = mysqli_prepare($conn, "SELECT kata_sandi FROM pengguna WHERE email = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);
            mysqli_stmt_bind_result($stmt, $hash_lama);
            if (mysqli_stmt_num_rows($stmt) > 0 && mysqli_stmt_fetch($stmt)) {
                if (password_verify($sandi_lama, $hash_lama)) {
                    mysqli_stmt_close($stmt);
                    $hash_baru = password_hash($sandi_baru, PASSWORD_DEFAULT);
                    $update = mysqli_prepare($conn, "UPDATE pengguna SET kata_sandi = ? WHERE email = ?");
                    if ($update) {
                        mysqli_stmt_bind_param($update, "ss", $hash_baru, $email);
                        if (mysqli_stmt_execute($update)) {
                            $response["result"] = 1;
                            $response["msg"] = "Kata sandi berhasil diperbarui";
                        } else {
                            $response["msg"] = "Gagal memperbarui kata sandi";
                        }
                        mysqli_stmt_close($update);
                    } else {
                        $response["msg"] = "Gagal menyiapkan query update";
                    }
                } else {
                    $response["msg"] = "Sandi lama salah";
                    mysqli_stmt_close($stmt);
                }
            } else {
                $response["msg"] = "Email tidak ditemukan";
                mysqli_stmt_close($stmt);
            }
        } else {
            $response["msg"] = "Gagal menyiapkan query";
        }
    } else {
        $response["msg"] = "Semua field harus diisi";
    }
}

echo json_encode($response);
mysqli_close($conn);
