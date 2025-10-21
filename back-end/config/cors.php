<?php

return [
    'paths' => ['api/*', 'sanctum/csrf-cookie', 'fotot/*'],
    'supports_credentials' => true,
    'allowed_methods' => ['*'],
    'allowed_origins' => ['http://localhost:5173'],
    'allowed_headers' => ['*'],
];
