<?php

return [
    'listing_fee' => (int) env('SOUQ_LISTING_FEE', 25000),
    'featured_fee' => (int) env('SOUQ_FEATURED_FEE', 50000),
    'shamcash_number' => env('SOUQ_SHAMCASH_NUMBER', '09XXXXXXXX'),
    'contact_whatsapp' => env('SOUQ_CONTACT_WHATSAPP'),
    'contact_email' => env('SOUQ_CONTACT_EMAIL'),
    'banner' => [
        'max_active' => 5,
        'rotate_seconds' => 5,
        'desktop' => ['width' => 1200, 'height' => 300],
        'mobile' => ['width' => 800, 'height' => 400],
        // عدد الأيام => السعر بالليرة (أرقام تجريبية، عدّلها)
        'durations' => [7 => 150000, 14 => 250000, 30 => 450000],
    ],
    // نص حالة "إغلاق الإعلان" حسب التصنيف (badge: الشارة على الكرت، action: نص الزر)
    'closed' => [
        'default' => ['badge' => 'مباع', 'action' => 'تحديد كمباع'],
        'real-estate' => ['badge' => 'مباع أو مؤجر', 'action' => 'تحديد كمباع أو مؤجر'],
        'jobs' => ['badge' => 'تم شغل الوظيفة', 'action' => 'تحديد: تم شغل الوظيفة'],
        'services' => ['badge' => 'غير متاح حالياً', 'action' => 'تحديد كغير متاح حالياً'],
    ],
];
