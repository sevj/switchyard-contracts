# Switchyard contracts

Interfaces and value objects that let the [Switchyard](https://github.com/sevj/switchyard) products
work together. No dependency and no service: a product can implement or call a contract without the
other product being installed.

Requires PHP 8.4.

| Contract | Implemented by | Used by |
|---|---|---|
| `Reference\ObjectReference` | every product: names its objects (`fluxx:run:01JDZ4K7`) | every product, to link to another product's objects |
| `Reference\ObjectReferenceResolverInterface` | each product, for its own references | a product showing a link: no resolver, no link; a resolver may give the object's state (`ReferenceState`, with a `Tone`) to show next to the link |
| `Correlation\CurrentCauseProviderInterface` | a product serving work that comes from outside (Tollbooth: the API call being served) | a product starting work, which records it as the cause (Fluxx's runs) |
| `Correlation\CausedObjectsProviderInterface` | a product that records causes (Fluxx: the runs an object started) | the cause's product, which links to what it started (Tollbooth's call detail) |
| `Correlation\CurrentWorkProviderInterface` | a cause provider whose causes are part of a larger unit of work (Fluxx: a step is part of its run) | a product recording causes, which groups what it recorded by unit of work (Signalbox's sends) |
| `Correlation\CausedFactsProviderInterface` (`@experimental`) | a product that records what a unit of work caused (Signalbox: the calls of a run), returning `CausedFact`s | a page showing a unit of work, which writes the facts under it (the suite's activity page) |
| `Correlation\ObjectSectionProviderInterface` (`@experimental`) | a product with something to show on another product's object page (Signalbox: the partner calls of a run), returning an `ObjectSection` as data | the object's product, which draws each section in its page (Fluxx's run page) |
| `Schedule\RecurringTaskProviderInterface` | a product with maintenance tasks (Fluxx's pruning, recaps…) | Headway, which runs them instead of a host crontab |
| `Schedule\SchedulableTargetProviderInterface` | a product or the host exposing what operators may schedule (Fluxx workflows) | Headway, which starts them on a schedule and follows what they started |
| `Schedule\TargetFinished` | a schedulable target's provider, dispatched through the host's event dispatcher when what it started is over (Fluxx: a run ended) | a scheduler (Headway), which ends its run at once instead of on its next poll |
| `Signal\SignalEvent` | a product, dispatched through the host's event dispatcher when something happens (Fluxx: a run failed) | an alerting product (Flagman), which listens for it |
| `Signal\SignalStateProviderInterface` | a product with conditions to watch (Fluxx: no live worker; Tollbooth: an endpoint's error rate) | an alerting product, which asks about once a minute |
| `Signal\AlertTypeProviderInterface` | every product emitting signals: its catalog of alert types, attributes and measures | an alerting product's rule editor |
| `Digest\DigestSectionProviderInterface` (`@experimental`) | each product with something to sum up (Fluxx: the runs of the period; Signalbox: the partner calls): its `DigestSectionType`s, and a `DigestSection` as data for a `DigestPeriod` | a digest product (Flagman), which draws the sections chosen in each digest and sends it |
| `Failure\CategorizedFailure` | an exception that knows whether trying again can help (Signalbox: a partner refused the content) | a product that retries (Fluxx: a business failure stops the step's retries) |
| `Failure\RetryLaterFailure` (`@experimental`) | a failure that will pass after a known time: `retryAt()` and a `reason()` (Signalbox: a quota reached, a partner asking to come back later) | a product that retries (Fluxx: the step waits until `retryAt()` without counting a retry) |
| `Partner\PartnerSectionProviderInterface` (`@experimental`) | each product working with partners (Tollbooth: API consumers and inbound sources; Signalbox: outbound calls), tag `switchyard.partner_section_provider` | switchyard-kit's partner page, one section per product; `Partner\PartnerKey` says what a key looks like |
| `Outcome\DeferredOutcome` (`@experimental`) | the inbound product (Tollbooth), dispatched through the host's event dispatcher when a partner answers a send later (an ack file, a delivery webhook), or the host itself | the outbound product (Signalbox), which attaches it to the send; `Outcome\OutcomeKind` says what the reference is per kind of send |

Register an implementation as a service; each product documents the tag or autoconfiguration it
reads.

## Versioning

Semantic Versioning. Every class, interface and enum under `src/` is public API, except what is marked
`@internal` (`Signal\AlertType::assertId()`) or `@experimental`:

- Adding a method to an interface, or a case to an enum, is a major version: products implement the
  interfaces and match on the enums (Headway on `Schedule\TargetStatus`). So the interfaces stay small.
- A value object may gain a constructor argument in a minor version, always last and optional, so
  name the arguments you pass after the third.
- The `Signal` namespace is `@experimental` until an alerting product ships on it: it may change in a
  minor version, with an upgrade note in the [changelog](CHANGELOG.md).

A product requires `^1.0`; the 0.x versions only added contracts, so `^0.1 || ^0.2 || ^0.3 || ^1.0`
also works while products move to 1.0.

## License

MIT, see [LICENSE](LICENSE).
