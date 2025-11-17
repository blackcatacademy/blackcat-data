<?php

declare(strict_types=1);

namespace BlackCat\Data\Config;

use BlackCat\Data\FeatureStore\FeatureSet;
use BlackCat\Data\FeatureStore\FeatureStore;
use BlackCat\Data\Governance\GovernanceRegistry;
use BlackCat\Data\Governance\GovernanceRule;
use BlackCat\Data\Pipeline\PipelineDefinition;
use BlackCat\Data\Pipeline\PipelineRegistry;
use InvalidArgumentException;

final class DataConfig
{
    private PipelineRegistry $pipelines;
    private FeatureStore $featureStore;
    private GovernanceRegistry $governance;
    private array $integrations;
    private ?string $telemetryFile;

    private function __construct(
        PipelineRegistry $pipelines,
        FeatureStore $featureStore,
        GovernanceRegistry $governance,
        array $integrations,
        ?string $telemetryFile
    ) {
        $this->pipelines = $pipelines;
        $this->featureStore = $featureStore;
        $this->governance = $governance;
        $this->integrations = $integrations;
        $this->telemetryFile = $telemetryFile;
    }

    public static function fromFile(string $path): self
    {
        if (!is_file($path)) {
            throw new InvalidArgumentException("Data config not found: {$path}");
        }

        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $payload = match ($ext) {
            'json' => json_decode((string) file_get_contents($path), true, flags: JSON_THROW_ON_ERROR),
            'php' => require $path,
            'yml', 'yaml' => self::parseYaml($path),
            default => throw new InvalidArgumentException("Unsupported config format: {$path}"),
        };

        if (!is_array($payload)) {
            throw new InvalidArgumentException("Data config must return array: {$path}");
        }

        $profileEnv = self::loadProfileEnv($payload);

        return self::fromArray(self::resolvePlaceholders($payload, $profileEnv));
    }

    /**
     * @param array<string,mixed> $payload
     */
    public static function fromArray(array $payload): self
    {
        $pipelines = [];
        foreach (($payload['pipelines'] ?? []) as $definition) {
            $pipelines[] = PipelineDefinition::fromArray($definition);
        }

        $featureSets = [];
        foreach (($payload['features'] ?? []) as $set) {
            $featureSets[] = FeatureSet::fromArray($set);
        }

        $rules = [];
        foreach (($payload['governance'] ?? []) as $rule) {
            $rules[] = GovernanceRule::fromArray($rule);
        }

        return new self(
            new PipelineRegistry($pipelines),
            new FeatureStore($featureSets),
            new GovernanceRegistry($rules),
            array_map('strval', $payload['integrations'] ?? []),
            isset($payload['telemetry']['prometheus_file']) ? (string) $payload['telemetry']['prometheus_file'] : null
        );
    }

    public function pipelines(): PipelineRegistry
    {
        return $this->pipelines;
    }

    public function featureStore(): FeatureStore
    {
        return $this->featureStore;
    }

    public function governance(): GovernanceRegistry
    {
        return $this->governance;
    }

    public function integrations(): array
    {
        return $this->integrations;
    }

    public function telemetryFile(): ?string
    {
        return $this->telemetryFile;
    }

    private static function parseYaml(string $path): array
    {
        if (!function_exists('yaml_parse_file')) {
            throw new InvalidArgumentException('ext-yaml is required to parse YAML configs');
        }

        $parsed = yaml_parse_file($path);
        if (!is_array($parsed)) {
            throw new InvalidArgumentException("Invalid YAML in {$path}");
        }

        return $parsed;
    }

    /**
     * @param mixed $value
     * @return mixed
     */
    private static function resolvePlaceholders(mixed $value, array $profileEnv): mixed
    {
        if (is_string($value)) {
            if (preg_match('/^\$\{env:([^}]+)}/', $value, $m)) {
                return $profileEnv[$m[1]] ?? getenv($m[1]) ?: '';
            }
            if (preg_match('/^\$\{file:([^}]+)}/', $value, $m)) {
                return is_file($m[1]) ? trim((string) file_get_contents($m[1])) : '';
            }
            return $value;
        }

        if (is_array($value)) {
            $resolved = [];
            foreach ($value as $key => $inner) {
                $resolved[$key] = self::resolvePlaceholders($inner, $profileEnv);
            }
            return $resolved;
        }

        return $value;
    }

    /**
     * @param array<string,mixed> $payload
     * @return array<string,string>
     */
    private static function loadProfileEnv(array $payload): array
    {
        $profile = $payload['config_profile'] ?? null;
        if (!is_array($profile)) {
            return [];
        }

        $file = $profile['file'] ?? null;
        if (!is_string($file) || !is_file($file)) {
            return [];
        }

        $targetEnv = $profile['environment'] ?? null;
        $targetName = $profile['name'] ?? null;

        $autoload = dirname(__DIR__, 3) . '/blackcat-config/src/autoload.php';
        if (is_file($autoload)) {
            require_once $autoload;
        }

        if (class_exists('\\BlackCat\\Config\\Config\\ProfileConfig')) {
            $profiles = \BlackCat\Config\Config\ProfileConfig::fromFile($file)->profiles();
            foreach ($profiles as $configProfile) {
                $match = ($targetName && $configProfile->name() === $targetName)
                    || ($targetEnv && $configProfile->environment() === $targetEnv);
                if ($match) {
                    return $configProfile->env();
                }
            }
        }

        $raw = require $file;
        if (!is_array($raw)) {
            return [];
        }

        foreach ($raw as $candidate) {
            $match = ($targetName && ($candidate['name'] ?? null) === $targetName)
                || ($targetEnv && ($candidate['environment'] ?? null) === $targetEnv);
            if ($match) {
                return $candidate['env'] ?? [];
            }
        }

        return [];
    }
}
