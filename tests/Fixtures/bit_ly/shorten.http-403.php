<?php

use GuzzleHttp\Psr7\Response;

return new Response(
    403,
    [
        'Content-Type' => 'application/json',
        'Server' => 'nginx',
        'Date' => 'Sat, 15 Jun 2019 11:55:09 GMT',
        'Content-Length' => '23',
        'Connection' => 'keep-alive',
        'Strict-Transport-Security' => 'max-age=31536000; includeSubDomains',
        'X-XSS-Protection' => '1; mode=blockFilter',
        'X-Content-Type-Options' => 'nosniff',
        'X-Frame-Options' => 'DENY',
        'Content-Security-Policy' => "default-src 'none",
    ],
    '{"message":"FORBIDDEN"}'
);
