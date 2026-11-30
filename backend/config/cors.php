
<?php

return [

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    'allowed_origins' => [
        'https://testingrendervercel-frontend-iota.vercel.app',
        'http://localhost:5173',
        'http://127.0.0.1:5173',
    ],

    // 🔴 ဒီနေရာမှာ Vercel URL Pattern ကို အောက်ပါအတိုင်း ထည့်ပေးလိုက်ပါ
    'allowed_origins_patterns' => [
        '/^https:\/\/testingrendervercel-frontend-.*\.vercel\.app$/',
    ],




    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,

];
