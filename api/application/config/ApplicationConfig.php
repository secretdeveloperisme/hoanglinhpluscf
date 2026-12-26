<?php
namespace Api\Application\Config;
use RuntimeException;
class ApplicationConfig
{
    public int $defaultPageStart;
    public int $defaultPageSize;
    public int $searchPageSize;
    public string $logConfigPath;
    public string $fileStoragePath;
    public int $ACCESS_TOKEN_EXPIRY;
    public int $REFRESH_TOKEN_EXPIRY;

    private function __construct(
        int $defaultPageStart,
        int $defaultPageSize,
        int $searchPageSize,
        string $logConfigPath,
        string $fileStoragePath,
        int $accessTokenExpiry,
        int $refreshTokenExpiry
    ) {
        $this->defaultPageStart = $defaultPageStart;
        $this->defaultPageSize = $defaultPageSize;
        $this->searchPageSize = $searchPageSize;
        $this->logConfigPath = $logConfigPath;
        $this->fileStoragePath = $fileStoragePath;
        $this->ACCESS_TOKEN_EXPIRY = $accessTokenExpiry;
        $this->REFRESH_TOKEN_EXPIRY = $refreshTokenExpiry;
    }

    public static function fromJson(string $json): ApplicationConfig
    {
        $config = json_decode($json);
        if (!is_object($config)) {
            throw new RuntimeException("Invalid JSON for application config.");
        }

        $integerFields = [
            'defaultPageStart',
            'defaultPageSize',
            'searchPageSize',
            'ACCESS_TOKEN_EXPIRY',
            'REFRESH_TOKEN_EXPIRY',
        ];
        foreach ($integerFields as $field) {
            if (!isset($config->$field) || !is_int($config->$field)) {
                throw new RuntimeException("Application config must include an integer $field.");
            }
        }

        $stringFields = ['logConfigPath', 'fileStoragePath'];
        foreach ($stringFields as $field) {
            if (!isset($config->$field) || !is_string($config->$field) || trim($config->$field) === '') {
                throw new RuntimeException("Application config must include a non-empty $field.");
            }
        }

        return new ApplicationConfig(
            $config->defaultPageStart,
            $config->defaultPageSize,
            $config->searchPageSize,
            $config->logConfigPath,
            $config->fileStoragePath,
            $config->ACCESS_TOKEN_EXPIRY,
            $config->REFRESH_TOKEN_EXPIRY
        );
    }

    public function getDefaultPageStart(): int
    {
        return $this->defaultPageStart;
    }

    public function getDefaultPageSize(): int
    {
        return $this->defaultPageSize;
    }

    public function getSearchPageSize(): int
    {
        return $this->searchPageSize;
    }

    public function getLogConfigPath(): string
    {
        return $this->logConfigPath;
    }

    public function getFileStoragePath(): string
    {
        return $this->fileStoragePath;
    }

    public function getAccessTokenExpiry(): int
    {
        return $this->ACCESS_TOKEN_EXPIRY;
    }

    public function getRefreshTokenExpiry(): int
    {
        return $this->REFRESH_TOKEN_EXPIRY;
    }
}

