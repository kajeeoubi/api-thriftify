<?php
header('Content-Type: application/json');

$response = [
    'result' => 0,
    'data' => null
];

if (isset($_GET['city']) && isset($_GET['province'])) {
    
    $cityName = trim(strtolower($_GET['city']));
    $provinceName = trim(strtolower($_GET['province']));

    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => "https://api.rajaongkir.com/starter/city",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "GET",
        CURLOPT_HTTPHEADER => [
            "key: 66ef7af46247b306a361b87e4bf6774a"
        ],
    ]);

    $apiResponse = curl_exec($curl);
    $err = curl_error($curl);
    curl_close($curl);

    if (!$err) {
        $data = json_decode($apiResponse, true);
        if (isset($data['rajaongkir']['results'])) {
            foreach ($data['rajaongkir']['results'] as $city) {
                $apiCityName = trim(strtolower(str_replace(['kota ', 'kabupaten '], '', $city['city_name'])));
                $apiProvinceName = trim(strtolower($city['province']));
                
                if ($apiCityName == $cityName && 
                    $apiProvinceName == $provinceName) {
                    $response['result'] = 1;
                    $response['data'] = [
                        'city_id' => $city['city_id'],
                        'city_name' => $city['city_name'],
                        'province' => $city['province']
                    ];
                    break;
                }
            }
        }
    }
}

echo json_encode($response);
