<?php

return [

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    // 🔴 ဘယ် URL ကပဲလာလာ လက်ခံဖို့အတွက် '*' တစ်ခုတည်းကိုပဲ ထည့်ပေးလိုက်ပါ
    'allowed_origins' => ['*'],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,

];
