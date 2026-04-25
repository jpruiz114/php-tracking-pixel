<?php

declare(strict_types=1);

namespace PhpTrackingPixel;

use PDO;

/**
 * Persists a resolved IP into IpLogs using a parameterized statement.
 */
final class IpLogWriter
{
    public function __construct(
        private readonly PDO $pdo,
    ) {}

    /**
     * @throws \PDOException when the insert fails
     */
    public function logIp(string $ip): void
    {
        $stmt = $this->pdo->prepare('INSERT INTO IpLogs (Ip) VALUES (:ip)');
        $stmt->bindValue(':ip', $ip, PDO::PARAM_STR);
        $stmt->execute();
    }

    public static function createFromEnv(): self
    {
        $host = self::requireEnvString('DB_HOST');
        $user = self::requireEnvString('DB_USER');
        $pass = getenv('DB_PASS');
        $pass = is_string($pass) ? $pass : '';
        $name = self::requireEnvString('DB_NAME');

        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $host, $name);

        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);

        return new self($pdo);
    }

    /**
     * Resolves the client IP from the current request and inserts one row.
     * No-op when no valid IP can be resolved (nothing is written).
     *
     * @throws \RuntimeException when required DB_* env vars are missing
     * @throws \PDOException when the insert fails
     */
    public static function logRequestIpFromEnv(): void
    {
        $ip = $_SERVER |> (new ClientIpResolver())->resolveFromServerArray(...);

        if ($ip === null || $ip === '') {
            return;
        }

        $writer = self::createFromEnv();
        $writer->logIp($ip);
    }

    private static function requireEnvString(string $name): string
    {
        $value = getenv($name);
        if ($value === false || $value === '') {
            throw new \RuntimeException(
                sprintf('Missing required environment variable %s (see README).', $name),
            );
        }

        return $value;
    }
}
