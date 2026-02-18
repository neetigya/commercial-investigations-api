<?php

declare(strict_types=1);

namespace NexusCommerce\CommercialInvestigations;

use Exception;

/**
 * High-level service: build XML and send to Commercial Investigations API.
 */
class CommercialInvestigationsService
{
    private CIConfig $config;
    private CIApiClient $client;

    public function __construct(CIConfig $config, ?CIApiClient $client = null)
    {
        $this->config = $config;
        $this->client = $client ?? new CIApiClient($config->getBaseUrl());
    }

    /**
     * Place a new order. Returns ['order_id' => string, 'status' => string] or throws.
     */
    public function placeOrder(
        array $subject,
        string $packageName,
        array $subpackages = [],
        array $employmentVerifications = [],
        array $educationVerifications = [],
        bool $includeReleaseForm = false,
        ?string $releaseFormBase64 = null,
        bool $includeResume = false,
        ?string $resumeBase64 = null
    ): array {
        $builder = new CIOrderBuilder($this->config);
        $builder->buildLoginXml();
        $builder->buildPlaceOrderXml(
            $subject,
            $packageName,
            $subpackages,
            $employmentVerifications,
            $educationVerifications,
            $includeReleaseForm,
            $releaseFormBase64,
            $includeResume,
            $resumeBase64
        );
        $xml = $builder->getXmlAsString();
        $response = $this->client->sendRequest($xml);
        $parsed = @simplexml_load_string($response);
        if ($parsed === false) {
            throw new Exception('Invalid XML response from Commercial Investigations API.');
        }
        if (isset($parsed->order[0])) {
            $orderId = (string)$parsed->order[0]->attributes()->orderID;
            return ['order_id' => $orderId, 'status' => 'Order Sent'];
        }
        $error = isset($parsed->error->errortext) ? (string)$parsed->error->errortext : 'Unknown error';
        throw new Exception('Order failed: ' . $error);
    }

    /**
     * Get results for an order. Returns raw XML response string.
     */
    public function getOrderResults(int $orderId, string $format = 'pdf'): string
    {
        $builder = new CIOrderBuilder($this->config);
        $builder->buildGetOrderResultsXml($orderId, $format);
        $xml = $builder->getXmlAsString();
        return $this->client->getOrderResults($xml);
    }
}
