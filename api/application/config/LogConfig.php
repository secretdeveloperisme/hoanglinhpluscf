<?php
namespace Api\Application\Config;
use RuntimeException;
class LogConfig
{
    public string $logDirPath;
    public string $logLevel;
    public int $maxFiles;

    private function __construct(string $logDirPath, string $logLevel, int $maxFiles)
    {
        $this->logDirPath = rtrim($logDirPath, DIRECTORY_SEPARATOR) ?: DIRECTORY_SEPARATOR;
        $this->logLevel = strtoupper($logLevel);
        $this->maxFiles = $maxFiles;
    }

    public static function fromJson(string $json): LogConfig
    {
        $config = json_decode($json);
        if (!is_object($config)) {
            throw new RuntimeException("Invalid JSON for log config.");
        }

        $logDirPath = $config->log_dir_path ?? null;
        $logLevel = $config->log_level ?? null;
        $maxFiles = $config->max_files ?? null;

        if (!is_string($logDirPath) || trim($logDirPath) === '') {
            throw new RuntimeException("Log config must include a non-empty log_dir_path.");
        }
        if (!is_string($logLevel) || !in_array(strtoupper($logLevel), ['DEBUG', 'INFO', 'WARNING', 'ERROR'], true)) {
            throw new RuntimeException("Log config has an invalid log_level.");
        }
        if (!is_int($maxFiles) || $maxFiles < 1) {
            throw new RuntimeException("Log config must include a positive integer max_files.");
        }

        return new LogConfig($logDirPath, $logLevel, $maxFiles);
    }
}
