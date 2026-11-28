# Changelog

All notable changes to **switchyard-contracts** are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and this project
adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [0.3.0] - 2026-11-28

### Added
- `Signal\SignalEvent`, `Signal\SignalState` and `Signal\SignalStateProviderInterface`: what a product reports
  for alerting, as events (a run failed) or states asked again at each evaluation (no live worker, an error rate).
- `Signal\AlertTypeProviderInterface`, `AlertType`, `AlertAttribute`, `Measure`, `SignalKind` and `Severity`:
  the catalog of what a product can emit, for a rule editor; a measure lets each rule set its own threshold.

## [0.2.0] - 2026-11-28

### Added
- `Correlation\CurrentCauseProviderInterface`: what causes work in this process now (the API call being
  served), so a product starting work records its cause without the host passing it along.
- `Correlation\CausedObjectsProviderInterface`: what a product started because of another product's object,
  so that object's page can link to it.

## [0.1.0] - 2026-11-28

### Added
- `ObjectReference` (`product:type:id`), `ObjectReferenceResolverInterface` and `ResolvedReference`,
  to link to another product's objects.
- `RecurringTaskProviderInterface` and `RecurringTask`, for the maintenance tasks a product needs run.
- `SchedulableTargetProviderInterface`, `SchedulableTarget`, `TargetParameter`, `ParameterType` and
  `TargetStatus`, for what operators may schedule, starting it and following
  what it started.
