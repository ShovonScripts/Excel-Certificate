<?php

declare(strict_types=1);

return [
    'name' => env('SCHOOL_NAME', 'Excel Education & Training Center'),
    'address' => env('SCHOOL_ADDRESS', 'Plot No 342 (Next to Kajla Bus Stand), South Ailpara, Donia, Jatrabari, Dhaka 1236, Bangladesh'),
    'phone' => env('SCHOOL_PHONE', '+880'),
    'email' => env('SCHOOL_EMAIL', 'info@exceleducation.com.bd'),
    'website' => env('SCHOOL_WEBSITE', 'https://exceleducation.com.bd'),
    'verify_base_url' => env('CERTIFICATE_VERIFY_BASE_URL', rtrim((string) env('APP_URL', 'http://localhost'), '/').'/verify'),
    'number_prefix' => env('CERTIFICATE_NUMBER_PREFIX', 'EET'),
    'fonts' => [
        'regular' => resource_path('fonts/NotoSansJP-Regular.ttf'),
        'bold' => resource_path('fonts/NotoSansJP-Bold.ttf'),
    ],
    'images' => [
        'background' => 'images/certificate/background.png',
        'logo' => 'images/certificate/logo.png',
        'seal' => 'images/certificate/seal.png',
        'divider' => 'images/certificate/divider.png',
    ],
];
