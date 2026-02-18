<?php

declare(strict_types=1);

namespace NexusCommerce\CommercialInvestigations;

/**
 * HTTP client for Commercial Investigations API. Sends XML requests and returns XML response.
 */
class CIApiClient
{
    private string $baseUrl;

    public function __construct(?string $baseUrl = null)
    {
        $this->baseUrl = $baseUrl ?? '';
    }

    public function sendRequest(string $xml): string
    {
        if ($this->baseUrl === '') {
            throw new \RuntimeException('Commercial Investigations API base_url is not configured. Set base_url in config.');
        }
        return $this->httpRequest($this->baseUrl, [], 'POST', $xml);
    }

    public function getOrderResults(string $xml): string
    {
        if ($this->baseUrl === '') {
            throw new \RuntimeException('Commercial Investigations API base_url is not configured. Set base_url in config.');
        }
        return $this->httpRequest($this->baseUrl, [], 'POST', $xml);
    }

    private function httpRequest(string $url, array $headers, string $method, string $body = ''): string
    {
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_HEADER, 0);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        if ($body !== '') {
            curl_setopt($curl, CURLOPT_POST, true);
            curl_setopt($curl, CURLOPT_POSTFIELDS, $body);
        }
        curl_setopt($curl, CURLOPT_HTTPHEADER, array_merge($headers, ['Content-Type: text/xml']));
        $data = curl_exec($curl);
        curl_close($curl);
        return $data === false ? '' : $data;
    }
}
