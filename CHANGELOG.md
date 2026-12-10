# Changelog

All notable changes to **switchyard-contracts** are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and this project
adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [1.8.0] - 2026-12-10

### Added
- `Digest\DigestSectionProviderInterface`, `DigestSectionType`, `DigestSection` and `DigestPeriod` (`@experimental`):
  a product lists the sections it can give to the suite's digests, and gives one for a period as data (title, tone,
  count, figures, cards, table and link, from the `Correlation` section blocks). A digest product (Flagman) draws
  the sections chosen in each digest and sends it; the giving product never depends on it.

## [1.7.0] - 2026-12-06

### Added
- `Link\CurrentOriginProviderInterface` (`@experimental`): a cause provider whose causes belong to a declared end
  implements it next to `CurrentCauseProviderInterface`, and answers with that end (Fluxx: the workflow of the
  current step). A product recording causes keeps it with each record and counts its link activity on it, one row
  per workflow or job instead of one per run. A provider that does not implement it is resolved later, as before.

## [1.6.0] - 2026-12-01

### Added
- `Correlation\CurrentWorkProviderInterface`: a cause provider whose causes are part of a larger unit of work
  implements it next to `CurrentCauseProviderInterface`, and answers with that unit of work (Fluxx: the run of the
  current step). A product recording causes asks the provider that gave the cause, and groups what it recorded by
  unit of work without reading another product's ids. A provider that does not implement it has a unit of work
  equal to its cause.
- `Correlation\CausedFactsProviderInterface` and `CausedFact` (`@experimental`): a product tells what a unit of
  work caused in a few short facts ("hubspot 952 calls", "12 held by the quota"), which another product writes
  under it (the suite's activity page).
- `Correlation\ObjectSectionProviderInterface` and `ObjectSection` (`@experimental`): a product gives its part
  of another product's object page as data (cards with figures and a series, a table, a link), which that page
  draws with the suite's components (Signalbox's partner calls on a Fluxx run). `SectionCard`, `SectionFact`,
  `SectionSeries`, `SectionTable`, `SectionColumn`, `SectionRow` and `SectionCell` make it up; a series and a
  table check their shape when built.
- `Reference\Tone`: neutral, ok, running, warning, bad, with `worst()`, for the states and figures a product
  hands to another one.
- `Reference\ReferenceState` and an optional last `state` argument to `ResolvedReference`: a resolver may give
  the object's current state ("running" for a Fluxx run), shown next to its link. A resolver that gives none is
  shown as before.

## [1.5.0] - 2026-11-30

### Added
- `Schedule\TargetFinished` (`@experimental`, 1.5): a provider dispatches it when something it started is over,
  with the reference `start()` returned and the finished `TargetStatus`. A scheduler ends its run at once
  instead of on its next poll of `status()`, which stays the safety net.
- `Failure\RetryLaterFailure` (`@experimental`, 1.5): a `CategorizedFailure` that will pass after a known time,
  with `retryAt()` and a `reason()` worded for people ("loopline quota (60/minute)"). Signalbox throws one when a
  client's limit, or the partner, holds a call; Fluxx waits until `retryAt()` instead of retrying, without
  counting a retry.
- `Link` (`@experimental`): every exchange of the application, declared by the code. `LinkEnd` is an object of a
  product (its reference), a product as a whole, a partner or a host system, written `product:type:id`,
  `product:x`, `partner:x` or `system:x`. `LinkKind`: delivers, starts, reads, schedules, calls, sends, answers,
  watches. `Link` joins two ends, says who declared it (a product, or `host`) and has a `key()`
  (`from|kind|to`). Products implement `LinkProviderInterface` (the links they know without running anything)
  and `LinkActivityProviderInterface` (what they saw go through: `LinkActivity` with counts, last exchange and
  last failure). The attribute `Attribute\Link` declares an exchange made by a class's own code; its `from`
  defaults to what runs the class.
- `Signal\AlertRuleLinkInterface` (`@experimental`): the alerting product gives the address of a new rule on an
  alert type, pre-filled with some of its attributes, or null when the type is unknown or the user may not
  create rules. Other products use it for a "Create an alert" link next to a workflow, an API or a job.
- `Inbound` (`@experimental`): `ReceptionFeedInterface` lets a product read the receptions of another one in
  batches (a Fluxx step reading what Tollbooth received on a source marked for pull). A consumer claims up
  to N receptions of a source for a lease, renews the lease, streams each content with `open()`, fails the
  ones it cannot use as it goes, then finishes once (everything it still holds is handled or failed) or
  releases them untouched. A lease that runs out gives the receptions back. `FeedSource` (name, partner,
  channel, label, receptions waiting) and `FeedItem` (reception id, source, received at, reference,
  external id, content type, size, metadata) carry no content.

## [1.3.0] - 2026-11-29

### Added
- `Outcome` (`@experimental`): `DeferredOutcome`, a partner's later answer to one of our sends (a mail
  delivered or bounced, a line of an acknowledgement file), dispatched as an event. It carries the partner
  key, the send's reference (per `OutcomeKind`: a message's Message-ID without angle brackets or its
  X-Signalbox-Send id, a dropped file's basename, a call's job id), an `OutcomeStatus` (progress, succeeded,
  failed; `isFinal()`), whether a failure is permanent, the partner's reason and code, the evidence, when it
  happened, and optionally the item inside the send and the recipient it is about. `key()` is what
  consumers deduplicate on: one reception may carry many outcomes, and a replay sends them again.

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
