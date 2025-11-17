<?php

declare(strict_types=1);

namespace BlackCat\Data\Integration;

use BlackCat\Data\Pipeline\PipelineDefinition;

final class OrchestratorTemplate
{
    public static function toWorkflow(PipelineDefinition $pipeline): array
    {
        return [
            'id' => 'data.' . $pipeline->id(),
            'name' => 'Data Pipeline ' . $pipeline->name(),
            'schedule' => $pipeline->schedule(),
            'tags' => ['data', 'etl'],
            'defaults' => [
                'pipeline' => $pipeline->id(),
                'source' => $pipeline->source()->type(),
                'sink' => $pipeline->sink()->type(),
            ],
            'steps' => [
                [
                    'id' => 'log.start',
                    'type' => 'log',
                    'config' => [
                        'message' => 'Starting data pipeline ${pipeline}',
                    ],
                ],
                [
                    'id' => 'http.trigger',
                    'type' => 'http.request',
                    'config' => [
                        'method' => 'POST',
                        'url' => 'https://data.internal/api/run',
                        'body' => [
                            'pipeline' => '${pipeline}',
                        ],
                    ],
                ],
            ],
        ];
    }
}
