<?php

return [
    'operating_hours' => [
        'weekday' => [
            'open_hour' => 15,
            'close_hour' => 22,
        ],
        'weekend' => [
            'open_hour' => 7,
            'close_hour' => 22,
        ],
    ],

    'rates' => [
        'day_rate' => 75000,
        'night_rate' => 100000,
        'night_start_hour' => 18,
    ],

    'payment_deadline_minutes' => 30,
];
