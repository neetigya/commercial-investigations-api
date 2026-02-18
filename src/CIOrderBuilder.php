<?php

declare(strict_types=1);

namespace NexusCommerce\CommercialInvestigations;

use SimpleXMLElement;

/**
 * Builds XML requests for Commercial Investigations API (login, place order, get order results).
 * All data is passed in as arrays; no database or framework dependencies.
 */
class CIOrderBuilder
{
    private CIConfig $config;
    private SimpleXMLElement $xml;

    public function __construct(CIConfig $config)
    {
        $this->config = $config;
        $this->xml = new SimpleXMLElement('<xml/>');
    }

    public function buildLoginXml(): void
    {
        $login = $this->xml->addChild('login');
        $login->addChild('account', $this->config->getAccount());
        $login->addChild('username', $this->config->getUsername());
        $login->addChild('password', htmlspecialchars($this->config->getPassword()));
        $this->xml->addChild('mode', $this->config->getMode());
    }

    /**
     * Build placeOrder XML. Subject must contain: first_name, last_name, dob, email.
     * Optional: middle_name, ssn, address, city, state, zip, gender, phone_number, dl_number, dl_state.
     * Employment/education arrays add verification sub-orders.
     */
    public function buildPlaceOrderXml(
        array $subject,
        string $packageName,
        array $subpackages = [],
        array $employmentVerifications = [],
        array $educationVerifications = [],
        bool $includeReleaseForm = false,
        ?string $releaseFormBase64 = null,
        bool $includeResume = false,
        ?string $resumeBase64 = null
    ): void {
        $placeOrder = $this->xml->addChild('placeOrder');
        $placeOrder->addChild('account', $this->config->getAccount());
        $placeOrder->addChild('username', $this->config->getUsername());

        $subj = $placeOrder->addChild('subject');
        $subj->addChild('name_first', (string)($subject['first_name'] ?? ''));
        $subj->addChild('name_middle', (string)($subject['middle_name'] ?? ''));
        $subj->addChild('name_last', (string)($subject['last_name'] ?? ''));
        if (!empty($subject['ssn'])) {
            $subj->addChild('ssn', preg_replace('/\D/', '', (string)$subject['ssn']));
        }
        $subj->addChild('country', (string)($subject['country'] ?? 'USA'));
        $subj->addChild('address', (string)($subject['address'] ?? ''));
        $subj->addChild('city', (string)($subject['city'] ?? ''));
        $subj->addChild('state', (string)($subject['state'] ?? ''));
        $subj->addChild('zip', (string)($subject['zip'] ?? ''));
        $subj->addChild('dob', preg_replace('/\D/', '', (string)($subject['dob'] ?? '')));
        $subj->addChild('email', (string)($subject['email'] ?? ''));
        if (isset($subject['gender'])) {
            $subj->addChild('gender', (string)$subject['gender']);
        }
        if (!empty($subject['phone_number'])) {
            $subj->addChild('phone_number', (string)$subject['phone_number']);
        }
        if (!empty($subject['dl_number']) && !empty($subject['dl_state'])) {
            $subj->addChild('dlnum', (string)$subject['dl_number']);
            $subj->addChild('dlstate', (string)$subject['dl_state']);
        }

        $placeOrder->addChild('package', $packageName);

        foreach ($subpackages as $subpackage) {
            $type = $this->mapSubpackageType($subpackage);
            if ($type !== null) {
                $subOrder = $placeOrder->addChild('subOrder');
                $subOrder->addAttribute('type', $type);
            }
        }
        foreach ($employmentVerifications as $emp) {
            $subOrder = $placeOrder->addChild('subOrder');
            $subOrder->addAttribute('type', 'Employment_verification');
            $subOrder->addChild('company_name', (string)($emp['company_name'] ?? ''));
            $subOrder->addChild('phone_number', (string)($emp['phone_number'] ?? ''));
            $subOrder->addChild('position', (string)($emp['position'] ?? ''));
            $subOrder->addChild('city', (string)($emp['city'] ?? ''));
            $subOrder->addChild('state', (string)($emp['state'] ?? ''));
            $subOrder->addChild('zip', (string)($emp['zip'] ?? ''));
            $subOrder->addChild('contact_current_employer', (string)($emp['contact_employer'] ?? ''));
            $subOrder->addChild('start_date', preg_replace('/\D/', '', (string)($emp['start_date'] ?? '')));
            $subOrder->addChild('end_date', preg_replace('/\D/', '', (string)($emp['end_date'] ?? '')));
        }
        foreach ($educationVerifications as $edu) {
            $subOrder = $placeOrder->addChild('subOrder');
            $subOrder->addAttribute('type', 'Education_verification');
            $subOrder->addChild('school_name', (string)($edu['school_name'] ?? ''));
            $subOrder->addChild('degree', (string)($edu['degree'] ?? ''));
            $subOrder->addChild('name_last', (string)($edu['name_last'] ?? ''));
            $subOrder->addChild('state', (string)($edu['state'] ?? ''));
            $subOrder->addChild('graduated', (string)($edu['graduated'] ?? 'Y'));
            $subOrder->addChild('graduation_date', preg_replace('/\D/', '', (string)($edu['graduation_date'] ?? '')));
        }

        $placeOrder->addChild('IncludeDefaultProducts');
        if ($includeReleaseForm && $releaseFormBase64 !== null) {
            $image = $placeOrder->addChild('image');
            $image->addAttribute('documenttype', 'Release Form');
            $image->addAttribute('pagerange', 'all');
            $image->addAttribute('format', 'pdf');
            $image->addChild('base64encodedimages', $releaseFormBase64);
        }
        if ($includeResume && $resumeBase64 !== null) {
            $image = $placeOrder->addChild('image');
            $image->addAttribute('documenttype', 'Resume');
            $image->addAttribute('pagerange', 'all');
            $image->addAttribute('format', 'pdf');
            $image->addChild('base64encodedimages', $resumeBase64);
        }
    }

    public function buildGetOrderResultsXml(int $orderId, string $format = 'pdf'): void
    {
        $this->buildLoginXml();
        $getOrderResults = $this->xml->addChild('getOrderResults');
        $getOrderResults->addAttribute('format', $format);
        $getOrderResults->addAttribute('orderID', (string)$orderId);
    }

    public function getXml(): SimpleXMLElement
    {
        return $this->xml;
    }

    public function getXmlAsString(): string
    {
        return $this->xml->asXML();
    }

    public function reset(): void
    {
        $this->xml = new SimpleXMLElement('<xml/>');
    }

    /**
     * Maps friendly subpackage names to provider API type codes.
     * Add or override mappings per your provider's documentation.
     */
    private function mapSubpackageType(string $name): ?string
    {
        $map = [
            'Work History Verification' => 'Employment_verification',
            'Academic Verification' => 'Education_verification',
            'Standard 10-Panel' => 'cp_drug_AC10U',
            '10-Panel Excluding THC' => 'cp_drug_AC10UNOTHC',
            'Motor Vehicle Record' => 'MVR',
        ];
        return $map[$name] ?? null;
    }
}
