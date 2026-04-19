<?php

return [
    'required' => ':attribute alanı zorunludur.',
    'string' => ':attribute geçerli bir metin olmalıdır.',
    'email' => ':attribute geçerli bir e-posta adresi olmalıdır.',
    'integer' => ':attribute bir sayı olmalıdır.',
    'numeric' => ':attribute sayısal bir değer olmalıdır.',
    'date' => ':attribute geçerli bir tarih olmalıdır.',
    'exists' => 'Seçilen :attribute geçersiz.',
    'unique' => ':attribute daha önce kullanılmış.',
    'different' => ':attribute farklı olmalıdır.',
    'min' => [
        'string' => ':attribute en az :min karakter olmalıdır.',
        'numeric' => ':attribute en az :min olmalıdır.',
        'array' => ':attribute en az :min öğe içermelidir.',
    ],
    'max' => [
        'string' => ':attribute en fazla :max karakter olabilir.',
        'numeric' => ':attribute en fazla :max olabilir.',
        'array' => ':attribute en fazla :max öğe içerebilir.',
    ],
    'attributes' => [
        'name' => 'ad soyad',
        'email' => 'e-posta',
        'phone' => 'telefon',
        'origin_city_id' => 'kalkış şehri',
        'destination_city_id' => 'varış şehri',
        'travel_date' => 'gidiş tarihi',
        'passenger_count' => 'yolcu sayısı',
        'card_holder_name' => 'kart sahibi adı',
        'card_number' => 'kart numarası',
        'expiry_month' => 'SKT ay',
        'expiry_year' => 'SKT yıl',
        'cvv' => 'CVV',
    ],
];
