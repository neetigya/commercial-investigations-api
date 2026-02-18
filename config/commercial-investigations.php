<?php

return [
    'account' => env('CI_ACCOUNT', ''),
    'username' => env('CI_USERNAME', ''),
    'password' => env('CI_PASSWORD', ''),
    'mode' => env('CI_MODE', 'TEST'),
    'base_url' => env('CI_BASE_URL', ''),
    'hierarchy_id' => (int) env('CI_HIERARCHY_ID', 1),
];
