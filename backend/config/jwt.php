<?php

return [

    'secret' => env('JWT_SECRET'),
    'algo' => 'HS256',
    'access_ttl' => env('JWT_ACCESS_TTL', 15),   // in minutes
    'refresh_ttl' => env('JWT_REFRESH_TTL', 43200), // in minutes (30 days)
    'issuer' => env('JWT_ISSUER', 'mini-ecommerce-api'),
    'audience' => env('JWT_AUDIENCE', 'mini-ecommerce-client'),
];
