# Switchyard contracts

Interfaces and value objects that let the [Switchyard](https://github.com/sevj/switchyard) products
work together. No dependency and no service: a product can implement or call a contract without the
other product being installed.

Requires PHP 8.4.

| Contract | Implemented by | Used by |
|---|---|---|
| `Reference\ObjectReference` | every product: names its objects (`fluxx:run:01JDZ4K7`) | every product, to link to another product's objects |
| `Reference\ObjectReferenceResolverInterface` | each product, for its own references | a product showing a link: no resolver, no link |
| `Schedule\RecurringTaskProviderInterface` | a product with maintenance tasks (Fluxx's pruning, recaps…) | Headway, which runs them instead of a host crontab |
| `Schedule\SchedulableTargetProviderInterface` | a product or the host exposing what operators may schedule (Fluxx workflows) | Headway, which starts them on a schedule and follows what they started |

Register an implementation as a service; each product documents the tag or autoconfiguration it
reads.

## Versioning

Semantic Versioning. Adding a method to an interface is a major version, so the interfaces stay
small.

## License

MIT, see [LICENSE](LICENSE).
