<?php

return [
    'min_wallet' => '200000',
    'fee' => '5',

    'google' => [
        'client_id' => '989885209571-4nst874d5bc63hbqj4b69bgq7gg98s5b.apps.googleusercontent.com',
        'client_secret' => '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',
        'redirect' => 'http://taphoammo.test/login/google/callback',
    ],
    
    'callback_cryptomus' => env('CALLBACK_CRYPTOMUS', 'https://addlike.net/api/v1/internal/deposit-callback-cryptomus'),
    'cryptomus_payment_key' => 'irGYe8uR3C5lWhEOuJmNiJR8gcq6Cpm8TLMWzS7gGcmQbCEEOfVfow7xTlwvxE6XgWlRdHnbrqy44eB7NZDgcCJ1pAe1NxTF1q3xcaHN2ZPDvFbmFTF1RMO5WmywqjIR',
    'cryptomus_merchant_uuid' => '35b00630-6267-43b4-91a8-5109f20f65f8',
    'exchange_key' => '31560fa591dbc6a15abf667a13414d91',

    'turnstile_site_key' => env('TURNSTILE_SITE_KEY'),
    'turnstile_secret_key' => env('TURNSTILE_SECRET_KEY'),
    'site_key_recaptcha' => env('G_RECAPTCHA_SITE_KEY', '6LdXNSgsAAAAAMXBI5wZ3pO77tiSf7QdYHBp-SPJ'),
    'secret_key_recaptcha' => env('G_RECAPTCHA_SECRET_KEY', '6LdXNSgsAAAAAEHl6_ZtB3KlVGHI-Dz24yKv9drl'),
    'telegram_bot' => [
        'token' => '7914412508:AAGXdNCISksn_sTaljRCVXMf4OHakWvUNhY',
        'username' => 'nvt_smsotp_bot'
    ],

    'categories' => [
        'general_question' => 'Câu hỏi chung',
        'technical_issue' => 'Vấn đề kỹ thuật',
        'payment' => 'Thanh toán',
        'product_service' => 'Sản phẩm dịch vụ',
        'complaint' => 'Khiếu nại',
    ],

    'statuses' => [
        'pending' => 'Chờ trả lời',
        'completed' => 'Đã trả lời',
        'cancel' => 'Đã đóng',
    ],

];