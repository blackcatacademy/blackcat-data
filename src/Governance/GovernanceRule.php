<?php

declare(strict_types=1);

namespace BlackCat\Data\Governance;

use InvalidArgumentException;

final class GovernanceRule
{
    private string $id;
    private string $type;
    private string $description;
    private array $targets;

    /**
     * @param string[] $targets
     */
    private function __construct(string $id, string $type, string $description, array $targets)
    {
        $this->id = $id;
        $this->type = $type;
        $this->description = $description;
        $this->targets = $targets;
    }

    /**
     * @param array<string,mixed> $payload
     */
    public static function fromArray(array $payload): self
    {
        foreach (['id', 'type'] as $field) {
            if (!isset($payload[$field])) {
                throw new InvalidArgumentException("Governance rule missing {$field}");
            }
        }

        return new self(
            (string) $payload['id'],
            (string) $payload['type'],
            (string) ($payload['description'] ?? ''),
            array_map('strval', $payload['targets'] ?? [])
        );
    }

    public function id(): string
    {
        return $this->id;
    }

    public function type(): string
    {
        return $this->type;
    }

    public function description(): string
    {
        return $this->description;
    }

    /**
     * @return string[]
     */
    public function targets(): array
    {
        return $this->targets;
    }
}
