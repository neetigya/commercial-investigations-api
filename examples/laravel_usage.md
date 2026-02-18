# Laravel usage

After installing and (optionally) publishing config:

```bash
php artisan vendor:publish --tag=commercial-investigations-config
```

## Facade

```php
use CommercialInvestigations;

$subject = [
    'first_name' => $request->input('first_name'),
    'last_name' => $request->input('last_name'),
    'dob' => $request->input('dob'),
    'email' => $request->input('email'),
];
$result = CommercialInvestigations::placeOrder($subject, 'Package Name');
$orderId = $result['order_id'];

$xmlResponse = CommercialInvestigations::getOrderResults((int) $orderId, 'pdf');
```

## Dependency injection

```php
use NexusCommerce\CommercialInvestigations\CommercialInvestigationsService;

public function __construct(
    private CommercialInvestigationsService $ci
) {}

public function store(Request $request)
{
    $result = $this->ci->placeOrder($subject, 'Package Name');
}
```

## .env

- `CI_ACCOUNT` – Your provider account ID
- `CI_USERNAME` – API username
- `CI_PASSWORD` – API credentials (keep secret, use env only)
- `CI_MODE` – `TEST` or `PROD`
- `CI_BASE_URL` – Your provider’s API endpoint URL (required)
