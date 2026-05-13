<?php

return [
    'default' => 'gemini',
    'default_for_images' => 'gemini',

    'providers' => [
        'gemini' => [
            'driver' => 'gemini',
            'key' => env('GEMINI_API_KEY'),
        ],
    ],
];