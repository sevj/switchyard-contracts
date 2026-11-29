# Changelog

All notable changes to **switchyard-contracts** are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and this project
adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [1.2.0] - 2026-11-29

### Added
- `Partner` (`@experimental`): `PartnerSectionProviderInterface` lets each product add its section to the suite's
  page about a partner (switchyard-kit), keyed by a partner key that is the same in every product
  (`PartnerKey`, a lower-case slug). A section has a title, a tone (`PartnerTone`), facts (`PartnerFact`),
  issues (`PartnerIssue`, with an optional `since`), a link and an optional small trend.

## [1.1.0] - 2026-11-29

### Added
- `Failure\CategorizedFailure`: an exception that says whether trying again can help (`isBusinessFailure()`). Signalbox's partner call failures implement it; Fluxx reads it to stop retrying a step whose error is a business failure.

## [1.0.0] - 2026-11-28

No change to the contracts since 0.3.0: this version settles what they promise (see *Versioning* in the
README).

### Changed
- The `Signal` namespace is marked `@experimental`: until an alerting product ships on it, it may change
  in a minor version. Reference, Correlation and Schedule follow Semantic Versioning, enum cases included.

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
