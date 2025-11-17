<?php

declare(strict_types=1);

namespace BlackCat\Data\Source;

use InvalidArgumentException;

final class SourceDefinition
{
    private string $type;
    private array $connection;
    private array $options;

    /**
     * @param array<string,mixed> $connection
     * @param array<string,mixed> $options
     */
    private function __construct(string $type, array $connection, array $options)
    {
        $this->type = $type;
        $this->connection = $connection;
        $this->options = $options;
    }

    /**
     * @param array<string,mixed> $payload
     */
    public static function fromArray(array $payload): self
    {
        if (!isset($payload['type'])) {
            throw new InvalidArgumentException('Source missing type');
        }

        return new self(
            (string) $payload['type'],
            is_array($payload['connection'] ?? null) ? $payload['connection'] : [],
            is_array($payload['options'] ?? null) ? $payload['options'] : []
        );
    }

    public function type(): string
    {
        return $this->type;
    }

    /**
     * @return array<string,mixed>
     */
    public function connection(): array
    {
        return $this->connection;
    }

    /**
     * @return array<string,mixed>
     */
    public function options(): array
    {
        return $this->options;
    }
}
