<?php

return [
    'default' => 'smtp',
    'mailers' => [
        'smtp' => [
            'transport' => 'smtp',
            'host' => 'smtp.gmail.com',
            'port' => 587,
            'encryption' => 'tls',
            'username' => 'caothihongnga1990@gmail.com',
            'password' => 'ywskbgadvkqiitlm',
            'timeout' => null,
            'auth_mode' => null,
        ],
        'mailgun' => [
            'transport' => 'mailgun',
        ],
    ],

    'from' => [
        'address' => 'caothihongnga1990@gmail.com',
        'name' => 'AddLike.Net',
    ],
];
