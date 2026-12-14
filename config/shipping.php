<?php

return [
    // RajaOngkir (Komerce) - https://rajaongkir.komerce.id/api/v1
    'rajaongkir' => [
        'base_url' => env('RAJAONGKIR_BASE_URL', 'https://rajaongkir.komerce.id/api/v1'),
        'key'      => env('RAJAONGKIR_API_KEY'),
        // true = pakai data tiruan (mock) tanpa memanggil API, berguna saat development / demo
        'fake'     => env('RAJAONGKIR_FAKE', true),
    ],

    // Pelacakan resi (BinderByte)
    'tracking' => [
        'base_url' => env('TRACKING_BASE_URL', 'https://api.binderbyte.com/v1'),
        'key'      => env('TRACKING_API_KEY'),
        'fake'     => env('TRACKING_FAKE', true),
    ],

    'couriers' => [
        'jne'     => 'JNE',
        'sicepat' => 'SiCepat',
        'jnt'     => 'J&T',
        'pos'     => 'POS Indonesia',
    ],
];
