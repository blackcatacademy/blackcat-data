<?php

declare(strict_types=1);

require __DIR__ . '/../src/autoload.php';

use BlackCat\Data\Config\DataConfig;
use BlackCat\Data\Pipeline\PipelineRunner;
use BlackCat\Data\Telemetry\MetricsCollector;

$config = DataConfig::fromFile(__DIR__ . '/../config/example.data.php');
$runner = new PipelineRunner(new MetricsCollector(null));

$pipeline = $config->pipelines()->get('orders_snapshot');
$result = $runner->run($pipeline);
assert($result['pipeline'] === 'orders_snapshot');

$metrics = $runner->metrics()->export();
assert(isset($metrics['pipeline_run_total']));

echo "Data smoke test ok\n";
