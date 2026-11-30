<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Schedule;

use Switchyard\Contracts\Reference\ObjectReference;

/**
 * Dispatched (through the host's event dispatcher) by a provider when something it started is over, so a
 * scheduler following it ends its run at once instead of on its next poll of status(). The poll stays the
 * safety net: an event may be lost, and a provider is not required to dispatch one.
 *
 * Dispatch it once the end is saved: a listener may call status() and must read the final state.
 *
 * @experimental
 */
final readonly class TargetFinished
{
    /**
     * @param ObjectReference $started the reference start() returned
     * @param TargetStatus    $status  a finished status: never Running
     */
    public function __construct(
        public ObjectReference $started,
        public TargetStatus $status,
    ) {
        if (!$status->isFinished()) {
            throw new \InvalidArgumentException(\sprintf('"%s" has not finished: a TargetFinished needs a finished status.', $started));
        }
    }
}
