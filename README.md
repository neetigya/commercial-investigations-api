# Commercial Investigations API – PHP Client

A standalone PHP client for the Commercial Investigations background check API. Build XML requests (place order, get results) and send them via a configurable HTTP client. **Optional Laravel integration** included (service provider, config, facade).

## Features

- **Place orders**: Build login + placeOrder XML from arrays (subject, package, subpackages, employment/education verifications).
- **Get order results**: Build getOrderResults XML and retrieve response (e.g. PDF).
- **No framework lock-in**: Use config and arrays; no database or app-specific dependencies.
- **Configurable**: Account, username, API credentials, mode (TEST/PROD), base URL from config or env.

## Requirements

- PHP 7.4+
- cURL extension
- SimpleXML extension
- Background check provider API account (account, username, and credentials from your provider).

## Installation

### Standalone PHP

```bash
composer require neetigya/commercial-investigations-api
```

### Laravel

```bash
composer require neetigya/commercial-investigations-api
```

Publish config (optional):

```bash
php artisan vendor:publish --tag=commercial-investigations-config
```

Add to `.env`:

```
CI_ACCOUNT=your-account-here
CI_USERNAME=your-username-here
CI_PASSWORD=your-api-credentials-here
CI_MODE=TEST
CI_BASE_URL=your-provider-endpoint-here
```

## Configuration

Use config array or env; never commit real credentials. Set `base_url` to your provider’s API endpoint (required).

```php
$config = new \NexusCommerce\CommercialInvestigations\CIConfig([
    'account' => 'your-account-here',
    'username' => 'your-username-here',
    'password' => 'your-api-credentials-here',
    'mode' => 'TEST', // or 'PROD'
    'base_url' => 'your-provider-endpoint-here',
    'hierarchy_id' => 1,
]);
```

## Usage

### Place an order (standalone)

```php
use NexusCommerce\CommercialInvestigations\CIConfig;
use NexusCommerce\CommercialInvestigations\CommercialInvestigationsService;

$config = new CIConfig([
    'account' => 'your-account-here',
    'username' => 'your-username-here',
    'password' => 'your-api-credentials-here',
    'mode' => 'TEST',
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
$result = $service->placeOrder($subject, 'Your Package Name');
// $result = ['order_id' => '...', 'status' => 'Order Sent']
```

### Get order results

```php
$xmlResponse = $service->getOrderResults((int) $orderId, 'pdf');
```

### Laravel (facade or injection)

```php
use CommercialInvestigations;

$result = CommercialInvestigations::placeOrder($subject, 'Package Name');
$xml = CommercialInvestigations::getOrderResults($orderId);
```

Or inject `CommercialInvestigationsService` in your controller.

## Subject array

Required: `first_name`, `last_name`, `dob`, `email`.  
Optional: `middle_name`, `ssn`, `address`, `city`, `state`, `zip`, `country`, `gender`, `phone_number`, `dl_number`, `dl_state`.

## Subpackages and verifications

- **Subpackages**: e.g. `['Work History Verification', 'Academic Verification', 'Standard 10-Panel', '10-Panel Excluding THC', 'Motor Vehicle Record']`. Map your provider’s package names in `CIOrderBuilder::mapSubpackageType()`.
- **Employment verifications**: array of `company_name`, `phone_number`, `position`, `city`, `state`, `zip`, `contact_employer`, `start_date`, `end_date`.
- **Education verifications**: array of `school_name`, `degree`, `name_last`, `state`, `graduated`, `graduation_date`.

## Domain context

Suitable for HR, staffing, or compliance workflows. Use `hierarchy_id` in config for multi-organization setups.

## License

This project is licensed under the MIT License. See [LICENSE](LICENSE) for the full text.
