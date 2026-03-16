<?php

use GuzzleHttp\Psr7\Response;

return new Response(
    400,
    [
        'Content-Type' => 'application/json; charset=UTF-8',
        'Vary' => ['X-Origin', 'Referer', 'Origin,Accept-Encoding'],
        'Date' => 'Sun, 23 Jun 2019 12:20:33 GMT',
        'Server' => 'ESF',
        'Cache-Control' => 'private',
        'X-XSS-Protection' => '0',
        'X-Frame-Options' => 'SAMEORIGIN',
        'X-Content-Type-Options' => 'nosniff',
        'Alt-Svc' => 'quic=":443"; ma=2592000; v="46,44,43,39"',
        'Accept-Ranges' => 'none',
        'Transfer-Encoding' => 'chunked',
    ],
    '{
  "error": {
    "code": 400,
    "message": "Link value cannot be empty [https://firebase.google.com/docs/dynamic-links/create-manually#parameters]",
    "status": "INVALID_ARGUMENT"
  }
}'
);
