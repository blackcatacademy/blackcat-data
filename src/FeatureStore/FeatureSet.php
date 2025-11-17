<?php

declare(strict_types=1);

namespace BlackCat\Data\FeatureStore;

use InvalidArgumentException;

final class FeatureSet
{
    private string $name;
    private string $description;
    /**
     * @var array<int,array<string,mixed>>
     */
    private array $features;
    /**
     * @var string[]
     */
    private array $tags;

    /**
     * @param array<int,array<string,mixed>> $features
     * @param string[] $tags
     */
    private function __construct(string $name, string $description, array $features, array $tags)
    {
        $this->name = $name;
        $this->description = $description;
        $this->features = $features;
        $this->tags = $tags;
    }

    /**
     * @param array<string,mixed> $payload
     */
    public static function fromArray(array $payload): self
    {
        if (!isset($payload['name'])) {
            throw new InvalidArgumentException('Feature set missing name');
        }

        return new self(
            (string) $payload['name'],
            (string) ($payload['description'] ?? ''),
            array_values($payload['features'] ?? []),
            array_map('strval', $payload['tags'] ?? [])
        );
    }

    public function name(): string
    {
        return $this->name;
    }

    public function description(): string
    {
        return $this->description;
    }

    /**
     * @return array<int,array<string,mixed>>
     */
    public function features(): array
    {
        return $this->features;
    }

    /**
     * @return string[]
     */
    public function tags(): array
    {
        return $this->tags;
    }
}
