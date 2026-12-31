<?php

return [
    'enabled' => (bool) env('SMS_ENABLED', false),
    'driver' => env('SMS_DRIVER', 'log'), // msgplus | log
    'otp_app_name' => env('SMS_APP_NAME', 'سوق الساحل'),

    'msgplus' => [
        'base_url' => env('MSGPLUS_BASE_URL', 'https://sms.msgplus.tech/api'),
        'api_key' => env('MSGPLUS_API_KEY'),
        'template_id' => (int) env('MSGPLUS_TEMPLATE_ID', 1),
        // ترتيب متغيّرات القالب P1..Pn: code | name | app
        'template_vars' => array_values(array_filter(array_map('trim', explode(',', (string) env('MSGPLUS_TEMPLATE_VARS', 'code'))))),
        'sender_name' => env('MSGPLUS_SENDER_NAME'),
        'timeout' => (int) env('MSGPLUS_TIMEOUT', 10),
    ],

    'limits' => [
        'per_number_daily' => (int) env('SMS_LIMIT_PER_NUMBER', 3),
        'per_user_daily' => (int) env('SMS_LIMIT_PER_USER', 3),
        'per_ip_daily' => (int) env('SMS_LIMIT_PER_IP', 10),
        'global_daily' => (int) env('SMS_LIMIT_GLOBAL', 300),
    ],
];