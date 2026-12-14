<?php
// Data sementara sebelum topik 3.0 (MySQL) | Temporary data before topic 3.0 (MySQL)
return [
    'admin@example.com' => [
        'name' => 'Administrator',
        'hash' => password_hash('Admin123', PASSWORD_BCRYPT),
    ],
    'ali@example.com' => [
        'name' => 'Ali bin Abu',
        'hash' => password_hash('Ali123', PASSWORD_BCRYPT),
    ],
];
