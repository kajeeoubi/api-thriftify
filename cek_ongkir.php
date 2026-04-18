<?php
include "koneksimysql.php";
header('Content-Type: application/json');

$response = [
    'result' => 0,
    'data' => []
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $origin = '399'; // Semarang
    $destination = $_POST['destination'] ?? '';
    $weight = $_POST['weight'] ?? '1000';
    $courier = $_POST['courier'] ?? '';

    if (!empty($destination) && !empty($courier)) {
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => "https://api.rajaongkir.com/starter/cost",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => "origin=" . $origin . "&destination=" . $destination . "&weight=" . $weight . "&courier=" . $courier,
            CURLOPT_HTTPHEADER => [
                "content-type: application/x-www-form-urlencoded",
                "key: 66ef7af46247b306a361b87e4bf6774a"
            ],
        ]);

        $apiResponse = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        if (!$err) {
            $response['result'] = 1;
            $response['data'] = json_decode($apiResponse, true);
        }
    }
}

echo json_encode($response);
