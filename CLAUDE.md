# Switchyard contracts

Interfaces and value objects shared by the Switchyard products (suite design: `../switchyard/docs/design/suite.md` §3, rule: what lets two products work together lives here; what a product implements to appear in the back office lives in switchyard-kit).

- Interfaces and value objects only. No dependency besides PHP, no service, no Symfony.
- Adding a method to an interface is a major version: keep interfaces small, think twice before adding one.
- Branches `feature/*` or `fix/*`, merged into `main` with `--no-ff` once `composer qa` is green. Changelog in Keep a Changelog. Git over SSH.
- Everything runs in Docker: `docker compose run --rm php composer qa`.
- Code style as the other packages: PHP 8.4, `declare(strict_types=1)`, final readonly value objects, php-cs-fixer `@Symfony`, PHPStan max.
