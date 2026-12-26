<?php
namespace Api\Utilities;
use RuntimeException;
use Api\Application\Config\LogConfig;
use Api\Utilities\ConfigUtility;

require_once __DIR__ . '/ConfigUtility.php';
require_once __DIR__ . '/../application/config/LogConfig.php';

class Logger
{
    private static ConfigUtility $configUtility;
    private static ?Logger $instance = null;

    private const LEVELS = ["DEBUG" => 0, "INFO" => 1, "WARNING" => 2, "ERROR" => 3];
    private string $logDir;
    private int $minLevel;
    private int $maxFiles;
    private string $logFile;

    private function __construct()
    {
        self::$configUtility = ConfigUtility::getInstance();
        $configPath = self::$configUtility->get()->logConfigPath;
        $configJson = file_get_contents($configPath);
        if ($configJson === false) {
            throw new RuntimeException("Unable to read log config file: " . $configPath);
        }
        $config = LogConfig::fromJson($configJson);

        $this->logDir = $config->logDirPath;
        $this->minLevel = self::LEVELS[$config->logLevel];
        $this->maxFiles = $config->maxFiles;
        $this->logFile = $this->logDir . '/app.log';

        if (!file_exists($this->logDir)) {
            mkdir($this->logDir, 0777, true);
        }
    }

    public static function getInstance(): Logger
    {
        if (self::$instance === null) {
            self::$instance = new Logger();
        }
        return self::$instance;
    }

    private function shouldLog(string $level): bool
    {
        return self::LEVELS[$level] >= $this->minLevel;
    }

    private function rollLog()
    {
        if (!file_exists($this->logFile)) return;

        for ($i = $this->maxFiles - 1; $i >= 1; $i--) {
            $src = "{$this->logFile}.$i";
            $dst = "{$this->logFile}." . ($i + 1);
            if (file_exists($src)) {
                rename($src, $dst);
            }
        }

        rename($this->logFile, "{$this->logFile}.1");
    }

    private function write(string $level, string $message)
    {
        if (!$this->shouldLog($level)) return;

        if (file_exists($this->logFile) && filesize($this->logFile) > 1024 * 1024) {
            $this->rollLog();
        }

        $time = date("Y-m-d H:i:s");
        $logLine = "[$time][$level] $message\n";
        file_put_contents($this->logFile, $logLine, FILE_APPEND);
    }

    public function error(string $msg)   { $this->write("ERROR", $msg); }
    public function warning(string $msg) { $this->write("WARNING", $msg); }
    public function info(string $msg)    { $this->write("INFO", $msg); }
    public function debug(string $msg)   { $this->write("DEBUG", $msg); }
}
