<?php
namespace Api\Utilities;
use RuntimeException;
class EnvironmentUtil
{
	private static bool $loaded = false;
	private static string $environmentPath = __DIR__ . '/../../.env';
	private static array $values = [];

	public static function load($filePath = null)
	{
		if (self::$loaded) {
			return;
		}

		$filePath = $filePath ?? self::$environmentPath;
		if (!is_file($filePath)) {
			throw new RuntimeException("Environment file not found: " . $filePath);
		}

		foreach ($_ENV as $key => $value) {
			if (is_string($key) && (is_string($value) || is_numeric($value))) {
				self::$values[$key] = (string) $value;
			}
		}

		foreach ($_SERVER as $key => $value) {
			if (is_string($key) && (is_string($value) || is_numeric($value))) {
				self::$values[$key] = (string) $value;
			}
		}

		$lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
		foreach ($lines as $line) {
			$line = trim($line);
			if ($line === '' || strpos($line, '#') === 0) {
				continue;
			}

			$separator = strpos($line, '=');
			if ($separator === false) {
				continue;
			}

			$key = trim(substr($line, 0, $separator));
			$value = trim(substr($line, $separator + 1));
			if ($key === '') {
				continue;
			}

			if ((substr($value, 0, 1) === '"' && substr($value, -1) === '"') ||
				(substr($value, 0, 1) === "'" && substr($value, -1) === "'")) {
				$value = substr($value, 1, -1);
			}

			if (!array_key_exists($key, self::$values)) {
				self::$values[$key] = $value;
				$_ENV[$key] = $value;
			}
		}

		self::$loaded = true;
	}

	public static function get(string $key, $default = null)
	{
		self::load();
		return array_key_exists($key, self::$values) ? self::$values[$key] : $default;
	}
}
