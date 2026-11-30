<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Link\Attribute;

use Switchyard\Contracts\Link\LinkKind;

/**
 * Declares an exchange made by the code of a class, when no building block declares it already: a step,
 * a handler or a command that injects a client, an HTTP client or a storage.
 *
 *     #[Link(to: 'signalbox:client:loopline', kind: LinkKind::Calls)]
 *     #[Link(to: 'system:roastery_erp', kind: LinkKind::Calls)]
 *
 * Without $from, the link starts from what runs the class: every workflow that uses the step, the source a
 * handler serves, the job that runs a command. With $from, from that end. Collected when the container is
 * built: nothing is read at run time.
 *
 * Ends are written as in LinkEnd::fromString(): "partner:x", "system:x", "product:x" or "product:type:id".
 *
 * @experimental
 */
#[\Attribute(\Attribute::TARGET_CLASS | \Attribute::IS_REPEATABLE)]
final readonly class Link
{
    public function __construct(
        public string $to,
        public LinkKind $kind = LinkKind::Calls,
        public ?string $from = null,
        public ?string $label = null,
    ) {
    }
}
