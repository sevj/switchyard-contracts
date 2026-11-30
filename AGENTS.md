# Switchyard contracts

Interfaces and value objects that let the Switchyard products work together, with no dependency and no service: a product can implement or call a contract without the other product being installed. Part of the [Switchyard](https://github.com/sevj/switchyard) suite.

This file guides an agent that develops switchyard-contracts itself. To use the contracts in a product or an application, read `README.md`.

Design: `docs/design/suite.md` §3 in the switchyard repository (`../switchyard`), and `docs/design/links.md` for the `Link` namespace. The rule: what lets two products work together lives here; what a product implements to appear in the back office lives in switchyard-kit; what it draws with lives in switchyard-ui.

## Workflow

- Default branch: `main`. One feature or fix per branch, cut from it: `feature/<name>`, `fix/<name>`. Never commit on the default branch.
- A branch is merged with `git merge --no-ff` once the feature is complete and `composer qa` is green.
- Merging into the default branch, pushing it, tagging and releasing are asked to the user first. Feature branches can be pushed.
- Git over SSH only (`git@github.com:sevj/switchyard-contracts.git`).
- `CHANGELOG.md` follows Keep a Changelog 1.1.0. The branch fills `[Unreleased]` as it goes, with *Upgrade notes* whenever a product has something to do; entries are written for the product developer, in full sentences. The release commit turns `[Unreleased]` into the version with its date, then the version is tagged `vX.Y.Z`.
- Commit messages in English, imperative mood, one concern per commit.
- A contract comes with the product that needs it: the product's branch declares this package's branch in its `composer.json` (`"sevj/switchyard-contracts": "dev-feature/<name> as 1.6.0"`, the version it will be released as) until both are released, so `composer install` works from a fresh clone.

## Running things

PHP is not installed on the host: everything runs in Docker. `vendor/` and the caches live in Docker volumes, never on the Windows bind mount. Containers are capped at 2 CPUs.

```
docker compose run --rm php composer install
docker compose run --rm php composer qa        # cs, stan, deptrac, test
docker compose run --rm php composer cs-fix
```

- Read the exit code of the command itself (`composer qa; echo $?`), never through a pipe.

## Architecture

- Interfaces, value objects and enums only. No dependency besides PHP: no service, no Symfony, no container wiring. Each product documents the tag or autoconfiguration it reads.
- One namespace per concern under `src/`, boundaries enforced by `deptrac.yaml`:

  | Namespace | Lets products… |
  | --- | --- |
  | `Reference` | name their objects (`fluxx:run:01JDZ4K7`) and resolve another product's references into links |
  | `Correlation` | record what caused a piece of work, and link back to what a cause started |
  | `Schedule` | hand their recurring tasks and schedulable targets to a scheduler, and tell it when a target finished |
  | `Signal` | emit events and states an alerting product turns into alerts |
  | `Failure` | tell whether trying again can help, or when it can |
  | `Partner` | show their section on the suite's partner page |
  | `Outcome` | carry an answer a partner sends later to the send it answers |
  | `Inbound` | read what the inbound product received, as a feed |
  | `Link` | declare the links between products and partners, and report their activity |

- Value objects are `final readonly`. Enums are backed when they are stored or sent.
- A new namespace or contract is added to the README's table: what implements it, what uses it.

## For the products

- Every product depends on this package; a break here breaks the suite. Prefer a new interface over a new method on an existing one.
- Adding a method to an interface, or a case to an enum, is a major version: products implement the interfaces and match on the enums.
- A value object may gain a constructor argument in a minor version, always last and optional.
- A new contract may be marked `@experimental` while the products that use it are still shaping it; it may then change in a minor version, with an upgrade note.

## Public API and versioning

Semantic Versioning. Every class, interface and enum under `src/` is public API, except what is marked `@internal` or `@experimental` (see the README's *Versioning*).

## Code style

- PHP 8.4. `declare(strict_types=1)`, constructor promotion, enums, `final readonly` value objects.
- Everything in English.
- Comments say why, never what. PHPDoc only for what PHP types cannot express: generics, array shapes, `@internal`, `@experimental`, and the contract's meaning for the implementer and the caller.
- php-cs-fixer with the `@Symfony` rule set, PHPStan at level max, deptrac for the namespace boundaries.

## Tests

- Unit tests for value objects that carry logic (parsing, validation, formatting). No tests for interfaces or plain getters.
- Layout: `tests/`, one test class per contract.
