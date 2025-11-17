<?php

declare(strict_types=1);

namespace BlackCat\Data\Governance;

final class GovernanceRegistry
{
    /**
     * @var GovernanceRule[]
     */
    private array $rules;

    /**
     * @param GovernanceRule[] $rules
     */
    public function __construct(array $rules)
    {
        $this->rules = $rules;
    }

    /**
     * @return GovernanceRule[]
     */
    public function all(): array
    {
        return $this->rules;
    }
}
