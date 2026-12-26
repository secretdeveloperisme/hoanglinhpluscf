<?php
namespace Api\Utilities;
use RuntimeException;
class EnvironmentUtil
{
	private static bool $loaded = false;
	private static string $environmentPath = __DIR__ . '/../../.env';

	public static function load($filePath = null)
	{
		if (self::$loaded) {
			return;
		}

		$filePath = $filePath ?? self::$environmentPath;
		if (!is_file($filePath)) {
			throw new RuntimeException("Environment file not found: " . $filePath);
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

			if (getenv($key) === false && !array_key_exists($key, $_ENV)) {
				$_ENV[$key] = $value;
				putenv($key . '=' . $value);
			}
		}

		self::$loaded = true;
	}

	public static function get(string $key, $default = null)
	{
		self::load();

		$value = getenv($key);
		if ($value !== false) {
			return $value;
		}

		return array_key_exists($key, $_ENV) ? $_ENV[$key] : $default;
	}
}
