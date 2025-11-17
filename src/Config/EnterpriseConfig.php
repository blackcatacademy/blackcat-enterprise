<?php

declare(strict_types=1);

namespace BlackCat\Enterprise\Config;

use BlackCat\Enterprise\Bundles\EnterpriseBundle;
use InvalidArgumentException;

final class EnterpriseConfig
{
    /**
     * @param EnterpriseBundle[] $bundles
     */
    private function __construct(
        private readonly array $bundles,
        private readonly string $storageDir
    ) {
    }

    public static function fromFile(string $path): self
    {
        if (!is_file($path)) {
            throw new InvalidArgumentException("Enterprise config not found: {$path}");
        }

        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $payload = match ($ext) {
            'php' => require $path,
            'json' => json_decode((string) file_get_contents($path), true, flags: JSON_THROW_ON_ERROR),
            default => throw new InvalidArgumentException("Unsupported config format: {$ext}"),
        };

        if (!is_array($payload)) {
            throw new InvalidArgumentException("Enterprise config must return array payload");
        }

        $payload = self::resolvePlaceholders($payload);

        $bundles = [];
        foreach ($payload['bundles'] ?? [] as $bundle) {
            $bundles[] = EnterpriseBundle::fromArray($bundle);
        }

        return new self(
            $bundles,
            (string) ($payload['storage_dir'] ?? __DIR__ . '/../../var')
        );
    }

    /**
     * @return EnterpriseBundle[]
     */
    public function bundles(): array
    {
        return $this->bundles;
    }

    public function storageDir(): string
    {
        return $this->storageDir;
    }

    private static function resolvePlaceholders(mixed $value): mixed
    {
        if (is_string($value)) {
            if (preg_match('/^\$\{env:([^}]+)}/', $value, $m)) {
                return getenv($m[1]) ?: '';
            }
            if (preg_match('/^\$\{file:([^}]+)}/', $value, $m)) {
                return is_file($m[1]) ? trim((string) file_get_contents($m[1])) : '';
            }
            return $value;
        }

        if (is_array($value)) {
            $resolved = [];
            foreach ($value as $key => $inner) {
                $resolved[$key] = self::resolvePlaceholders($inner);
            }
            return $resolved;
        }

        return $value;
    }
}
