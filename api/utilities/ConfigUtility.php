<?php
namespace Api\Utilities;

use Api\Utilities\EnvironmentUtil;
use Api\Application\Config\ApplicationConfig;
use Exception;
use RuntimeException;

require_once __DIR__ . '/EnvironmentUtil.php';
require_once __DIR__ . '/../application/config/ApplicationConfig.php';

class ConfigUtility
{
    private string $configPath = __DIR__ . '/../configs/application_config.json';

    private ?ApplicationConfig $config = null;

    private function __construct()
    {
        $configPath = EnvironmentUtil::get('APP_CONFIG_PATH', $this->configPath);
        $this->configPath = $configPath;
    }

    public static function getInstance(): ConfigUtility
    {
        static $instance = null;
        if ($instance === null) {
            $instance = new ConfigUtility();
        }
        $instance->loadConfig();
        return $instance;
    }

    private function loadConfig(): void
    {
        if ($this->config === null) {
            if (!file_exists($this->configPath)) {
                throw new Exception("Config file not found: " . $this->configPath);
            }
            $json = file_get_contents($this->configPath);
            if ($json === false) {
                throw new RuntimeException("Unable to read config file: " . $this->configPath);
            }
            $this->config = ApplicationConfig::fromJson($json);
        }
    }

    public function get(): ApplicationConfig
    {
        return $this->getApplicationConfig();
    }

    private function getApplicationConfig(): ApplicationConfig
    {
        if ($this->config === null) {
            throw new RuntimeException("Application config has not been loaded.");
        }

        return $this->config;
    }
}
