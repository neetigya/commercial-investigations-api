<?php

/**
 * Example: Place a background check order (standalone).
 * Set CI_ACCOUNT, CI_USERNAME, CI_PASSWORD, CI_BASE_URL in env or edit config.
 */

require_once __DIR__ . '/../vendor/autoload.php';

use NexusCommerce\CommercialInvestigations\CIConfig;
use NexusCommerce\CommercialInvestigations\CommercialInvestigationsService;

$config = new CIConfig([
    'account' => getenv('CI_ACCOUNT') ?: 'your-account-here',
    'username' => getenv('CI_USERNAME') ?: 'your-username-here',
    'password' => getenv('CI_PASSWORD') ?: 'your-api-credentials-here',
    'mode' => getenv('CI_MODE') ?: 'TEST',
    'base_url' => getenv('CI_BASE_URL') ?: 'your-provider-endpoint-here',
]);
$service = new CommercialInvestigationsService($config);

$subject = [
    'first_name' => 'Jane',
    'last_name' => 'Doe',
    'dob' => '1990-01-15',
    'email' => 'jane@example.com',
    'address' => '123 Main St',
    'city' => 'Anytown',
    'state' => 'NY',
    'zip' => '10001',
];

try {
    $result = $service->placeOrder($subject, 'Your Package Name');
    echo "Order ID: " . $result['order_id'] . "\n";
    echo "Status: " . $result['status'] . "\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
