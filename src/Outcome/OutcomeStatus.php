<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Outcome;

/**
 * What became of a send, as the partner reports it.
 *
 * @experimental
 */
enum OutcomeStatus: string
{
    /** Still on its way: opened, in transit, deferred by the receiving server. */
    case Progress = 'progress';

    /** Delivered, processed, accepted by the partner's business rules. */
    case Succeeded = 'succeeded';

    /** Bounced, refused, rejected by the partner. */
    case Failed = 'failed';

    /**
     * Succeeded and failed are final: a consumer keeps a final status over a later progress outcome
     * for the same send and item.
     */
    public function isFinal(): bool
    {
        return self::Progress !== $this;
    }
}
