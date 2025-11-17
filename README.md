# BlackCat Data Services

Repo pro datovou platformu (ETL, warehousing, feature store). Integruje `blackcat-analytics`, `blackcat-database`, `blackcat-orchestrator`. Poskytne run-ready data pipelines.

## Stage 1 – Deliverables

- `config/example.data.php` + `DataConfig` loader (`src/Config`) opisující pipelines, feature sety, governance pravidla. Konfigurace podporuje `${env:}` placeholders a profily z `blackcat-config` + definuje telemetry výstup (`var/metrics.prom`).
- Pipeline runtime (`PipelineRunner`) + CLI `bin/data` s příkazy:
  - `pipeline:list|show|run`
  - `feature:list`, `governance:list`
  - `orchestrator:manifest <id>` – generuje workflow JSON pro `blackcat-orchestrator`.
  - `metrics` – lokální counters (Prometheus-ready).
- Source/Sink definice (Postgres, Kafka, S3, ClickHouse) + governance rule registry.
- Telemetry skeleton pro budoucí exporter (`blackcat-observability`).
- README/ROADMAP aktualizované o Stage 1 stav.

### Quick start

```bash
# Vylistuj pipelines
blackcat-data/bin/data blackcat-data/config/example.data.php pipeline:list

# Spusť pipeline (dry-run metrics)
blackcat-data/bin/data blackcat-data/config/example.data.php pipeline:run orders_snapshot

# Generuj orchestrator manifest
blackcat-data/bin/data blackcat-data/config/example.data.php orchestrator:manifest orders_snapshot
```
