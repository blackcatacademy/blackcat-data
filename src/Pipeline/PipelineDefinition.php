<?php

declare(strict_types=1);

namespace BlackCat\Data\Pipeline;

use BlackCat\Data\Sink\SinkDefinition;
use BlackCat\Data\Source\SourceDefinition;
use InvalidArgumentException;

final class PipelineDefinition
{
    private string $id;
    private string $name;
    private string $schedule;
    private SourceDefinition $source;
    private SinkDefinition $sink;
    private array $transforms;

    /**
     * @param array<int,array<string,mixed>> $transforms
     */
    private function __construct(
        string $id,
        string $name,
        string $schedule,
        SourceDefinition $source,
        SinkDefinition $sink,
        array $transforms
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->schedule = $schedule;
        $this->source = $source;
        $this->sink = $sink;
        $this->transforms = $transforms;
    }

    /**
     * @param array<string,mixed> $payload
     */
    public static function fromArray(array $payload): self
    {
        foreach (['id', 'name', 'schedule', 'source', 'sink'] as $field) {
            if (!isset($payload[$field])) {
                throw new InvalidArgumentException("Pipeline missing {$field}");
            }
        }

        return new self(
            (string) $payload['id'],
            (string) $payload['name'],
            (string) $payload['schedule'],
            SourceDefinition::fromArray($payload['source']),
            SinkDefinition::fromArray($payload['sink']),
            array_values($payload['transforms'] ?? [])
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

    public function schedule(): string
    {
        return $this->schedule;
    }

    public function source(): SourceDefinition
    {
        return $this->source;
    }

    public function sink(): SinkDefinition
    {
        return $this->sink;
    }

    /**
     * @return array<int,array<string,mixed>>
     */
    public function transforms(): array
    {
        return $this->transforms;
    }
}
