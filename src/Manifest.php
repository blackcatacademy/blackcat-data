<?php

declare(strict_types=1);

namespace BlackCat\Data;

/**
 * Auto-generated descriptor stub to anchor blackcat-data source tree.
 * Populate orchestrators/services per docs/ROADMAP.md.
 */
final class Manifest
{
    public const REPOSITORY = 'blackcat-data';

    public static function describe(): array
    {
        return [
            'repository' => self::REPOSITORY,
            'role' => 'Data platform services.',
            'integrations' => 'ETL pipelines, feature store, analytics mart integration.',
            'status' => 'bootstrap',
        ];
    }
}
