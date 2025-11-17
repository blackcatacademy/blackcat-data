<?php

declare(strict_types=1);

namespace BlackCat\Data\Pipeline;

use InvalidArgumentException;

final class PipelineRegistry
{
    /**
     * @var array<string,PipelineDefinition>
     */
    private array $pipelines = [];

    /**
     * @param PipelineDefinition[] $pipelines
     */
    public function __construct(array $pipelines)
    {
        foreach ($pipelines as $pipeline) {
            $this->pipelines[$pipeline->id()] = $pipeline;
        }
        ksort($this->pipelines);
    }

    /**
     * @return PipelineDefinition[]
     */
    public function all(): array
    {
        return array_values($this->pipelines);
    }

    public function get(string $id): PipelineDefinition
    {
        if (!isset($this->pipelines[$id])) {
            throw new InvalidArgumentException("Pipeline {$id} not found");
        }

        return $this->pipelines[$id];
    }
}
