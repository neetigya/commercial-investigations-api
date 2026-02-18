<?php

declare(strict_types=1);

namespace NexusCommerce\CommercialInvestigations\Laravel;

use Illuminate\Support\Facades\Facade;

/**
 * @method static array placeOrder(array $subject, string $packageName, array $subpackages = [], array $employmentVerifications = [], array $educationVerifications = [], bool $includeReleaseForm = false, ?string $releaseFormBase64 = null, bool $includeResume = false, ?string $resumeBase64 = null)
 * @method static string getOrderResults(int $orderId, string $format = 'pdf')
 *
 * @see \NexusCommerce\CommercialInvestigations\CommercialInvestigationsService
 */
class CommercialInvestigationsFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \NexusCommerce\CommercialInvestigations\CommercialInvestigationsService::class;
    }
}
