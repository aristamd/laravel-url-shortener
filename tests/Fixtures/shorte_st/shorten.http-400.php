<?php

use GuzzleHttp\Psr7\Response;

return new Response(
    400,
    [
        'Content-Type' => 'text/html; charset=UTF-8',
        'Server' => 'nginx',
        'Transfer-Encoding' => 'chunked',
        'X-Powered-By' => 'PHP/5.6.37-0+deb8u1',
        'Set-Cookie' => [
            'PHPSESSID=h9av5fl0ngpbqnvkfe0f91os61; expires=Sun, 09-Jun-2019 22:46:01 GMT; Max-Age=3600; path=/; domain=.shorte.st; HttpOnly',
            'cookies-enable=1; path=/; httponly'
        ],
        'Cache-Control' => 'no-cache',
        'Date' => 'Sun, 09 Jun 2019 21:46:01 GMT',
        'X-Server-ID' => 'shn06',
        'X-UA-Compatible' => 'IE=Edge',
    ],
    ''
);
