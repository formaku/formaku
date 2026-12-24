<?php

// Addresses of the reverse proxy in front of the application, separated by commas.
// "private_ranges" trusts loopback and private networks. Leave empty when clients connect directly.
return [
    'proxies' => env('TRUSTED_PROXIES') ?: null,
];
