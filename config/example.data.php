<?php

declare(strict_types=1);

return [
    'config_profile' => [
        'file' => dirname(__DIR__) . '/../blackcat-config/config/profiles.php',
        'environment' => 'development',
    ],
    'integrations' => [
        'database' => 'blackcat-database',
        'storage' => 'blackcat-storage',
        'analytics' => 'blackcat-analytics',
        'orchestrator' => 'blackcat-orchestrator',
    ],
    'telemetry' => [
        'prometheus_file' => __DIR__ . '/../var/metrics.prom',
    ],
    'pipelines' => [
        [
            'id' => 'orders_snapshot',
            'name' => 'Orders Snapshot',
            'schedule' => '0 * * * *',
            'source' => [
                'type' => 'postgres',
                'connection' => [
                    'dsn' => '${env:DB_DSN}',
                ],
            ],
            'sink' => [
                'type' => 'clickhouse',
                'connection' => [
                    'dsn' => '${env:CLICKHOUSE_DSN}',
                ],
            ],
            'transforms' => [
                ['type' => 'mask', 'columns' => ['email']],
                ['type' => 'rename', 'mapping' => ['created_at' => 'order_created_at']],
            ],
        ],
        [
            'id' => 'events_cdc',
            'name' => 'Events CDC',
            'schedule' => '*/15 * * * *',
            'source' => [
                'type' => 'kafka',
                'options' => ['topic' => 'blackcat.events'],
            ],
            'sink' => [
                'type' => 's3',
                'connection' => [
                    'bucket' => 'blackcat-data-lake',
                ],
            ],
        ],
    ],
    'features' => [
        [
            'name' => 'customer_ltv',
            'description' => 'Lifetime value + churn prediction attributes.',
            'tags' => ['ml', 'customer'],
            'features' => [
                ['name' => 'ltv_90d', 'type' => 'float'],
                ['name' => 'churn_score', 'type' => 'float'],
            ],
        ],
    ],
    'governance' => [
        [
            'id' => 'rule_mask_pii',
            'type' => 'pii_mask',
            'description' => 'Ensure PII columns are masked before leaving db.',
            'targets' => ['orders_snapshot'],
        ],
    ],
];
