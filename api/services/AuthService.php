<?php
namespace Api\Services;
use Api\Utilities\JWTUtility;
use Api\Dtos\JwtUser;
use Api\Utilities\ConfigUtility;

require_once __DIR__ . '/../utilities/JWTUtility.php';
require_once __DIR__ . '/../dtos/JwtUser.php';
require_once __DIR__ . '/../utilities/ConfigUtility.php';

class AuthService
{
    private JWTUtility $jwtUtility;
    private int $accessTokenExpiry; // seconds
    private int $refreshTokenExpiry; // seconds
    private static ConfigUtility $configUtility;

    static $authService;


    public static function get_instance(): AuthService
    {
        if (AuthService::$authService === null) {
            AuthService::$authService = new AuthService();
        }
        return AuthService::$authService;
    }

    public function __construct()
    {
        self::$configUtility = ConfigUtility::getInstance();
        $applicationConfig = self::$configUtility->get();
        $this->jwtUtility = JWTUtility::getInstance();
        $this->accessTokenExpiry = $applicationConfig->ACCESS_TOKEN_EXPIRY;
        $this->refreshTokenExpiry = $applicationConfig->REFRESH_TOKEN_EXPIRY;
    }

    public function getAccessTokenExpiry(): int
    {
        return $this->accessTokenExpiry;
    }

    public function getRefreshTokenExpiry(): int
    {
        return $this->refreshTokenExpiry;
    }

    public function generateAccessToken(array $userPayload): string
    {
        $payload = $userPayload;
        $payload['type'] = 'access';
        $nowUtc = time();
        $payload['iat'] = $nowUtc;
        $payload['exp'] = $nowUtc + $this->accessTokenExpiry;
        return $this->jwtUtility->encode($payload);
    }

    public function generateRefreshToken(array $userPayload): string
    {
        $payload = $userPayload;
        $payload['type'] = 'refresh';
        $nowUtc = time();
        $payload['iat'] = $nowUtc;
        $payload['exp'] = $nowUtc + $this->refreshTokenExpiry;
        return $this->jwtUtility->encode($payload);
    }

    public function verifyToken(string $token): JwtUser|false
    {
        return $this->jwtUtility->decode($token);
    }

    public function isAdmin($token): bool
    {
        $user = $this->verifyToken($token);
        if ($user && $user->role === 'admin') {
            return true;
        }
        return false;
    }
}

AuthService::$authService = AuthService::get_instance();

?>
