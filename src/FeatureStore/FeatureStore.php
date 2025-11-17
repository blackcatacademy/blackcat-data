<?php

declare(strict_types=1);

namespace BlackCat\Data\FeatureStore;

final class FeatureStore
{
    /**
     * @var FeatureSet[]
     */
    private array $sets;

    /**
     * @param FeatureSet[] $sets
     */
    public function __construct(array $sets)
    {
        $this->sets = $sets;
    }

    /**
     * @return FeatureSet[]
     */
    public function all(): array
    {
        return $this->sets;
    }
}
