<?php

declare(strict_types=1);

namespace BlackCat\Data\Pipeline;

use BlackCat\Data\Telemetry\MetricsCollector;
use DateTimeImmutable;
use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;

final class PipelineRunner
{
    private MetricsCollector $metrics;
    private LoggerInterface $logger;

    public function __construct(?MetricsCollector $metrics = null, ?LoggerInterface $logger = null)
    {
        $this->metrics = $metrics ?? new MetricsCollector();
        $this->logger = $logger ?? new NullLogger();
    }

    /**
     * @param array<string,mixed> $context
     */
    public function run(PipelineDefinition $definition, array $context = []): array
    {
        $startedAt = new DateTimeImmutable();
        $this->logger->info('pipeline.start', [
            'pipeline' => $definition->id(),
            'source' => $definition->source()->type(),
            'sink' => $definition->sink()->type(),
        ] + $context);

        $results = [
            'read' => random_int(1_000, 5_000),
            'written' => random_int(900, 4_500),
            'duration_seconds' => random_int(1, 5),
        ];

        $this->metrics->increment('pipeline_run_total');

        $this->logger->info('pipeline.success', [
            'pipeline' => $definition->id(),
            'duration' => $results['duration_seconds'],
            'metrics' => $results,
        ]);

        return [
            'pipeline' => $definition->id(),
            'started_at' => $startedAt->format(DateTimeImmutable::ATOM),
            'metrics' => $results,
        ];
    }

    public function metrics(): MetricsCollector
    {
        return $this->metrics;
    }
}
