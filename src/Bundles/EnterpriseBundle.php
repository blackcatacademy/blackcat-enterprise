<?php

declare(strict_types=1);

namespace BlackCat\Enterprise\Bundles;

use InvalidArgumentException;

final class EnterpriseBundle
{
    private function __construct(
        private readonly string $id,
        private readonly string $name,
        private readonly array $features,
        private readonly array $modules
    ) {
    }

    /**
     * @param array<string,mixed> $payload
     */
    public static function fromArray(array $payload): self
    {
        foreach (['id', 'name'] as $field) {
            if (!isset($payload[$field])) {
                throw new InvalidArgumentException("Bundle missing {$field}");
            }
        }

        return new self(
            (string) $payload['id'],
            (string) $payload['name'],
            array_map('strval', $payload['features'] ?? []),
            array_map('strval', $payload['modules'] ?? [])
        );
    }

    public function id(): string
    {
        return $this->id;
    }

    public function name(): string
    {
        return $this->name;
    }

    /**
     * @return string[]
     */
    public function features(): array
    {
        return $this->features;
    }

    /**
     * @return string[]
     */
    public function modules(): array
    {
        return $this->modules;
    }
}
