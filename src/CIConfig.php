<?php

declare(strict_types=1);

namespace NexusCommerce\CommercialInvestigations;

/**
 * Configuration for Commercial Investigations API.
 * Use hierarchy_id for multi-organization scenarios.
 */
class CIConfig
{
    public const MODE_TEST = 'TEST';
    public const MODE_PROD = 'PROD';

    private string $account;
    private string $username;
    private string $password;
    private string $mode;
    private string $baseUrl;
    private int $hierarchyId;

    public function __construct(array $config)
    {
        $this->account = $config['account'] ?? '';
        $this->username = $config['username'] ?? '';
        $this->password = $config['password'] ?? '';
        $this->mode = $config['mode'] ?? self::MODE_TEST;
        $this->baseUrl = $config['base_url'] ?? '';
        $this->hierarchyId = (int)($config['hierarchy_id'] ?? 1);
    }

    public function getAccount(): string
    {
        return $this->account;
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function getMode(): string
    {
        return $this->mode;
    }

    public function getBaseUrl(): string
    {
        return $this->baseUrl;
    }

    public function getHierarchyId(): int
    {
        return $this->hierarchyId;
    }
}
