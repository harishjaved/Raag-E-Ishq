<?php

$payload = 'upi://pay?pa=BHARATPE09911779353@yesbankltd&pn=JEEVDAYA COWCARE ORGANIZATION&cu=INR&bpsign=MytNOG9IbTlETDdndUNlQnplck9VSUE3RGVIZUwvM0xqcUxlUUJ3a0V3ST0=';
parse_str((string) parse_url($payload, PHP_URL_QUERY), $upi);

return [
    'payload' => $payload,
    'address' => $upi['pa'],
    'payee' => $upi['pn'],
];
