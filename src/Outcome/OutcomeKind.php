<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Outcome;

/**
 * Which kind of send a deferred outcome answers, and so what its reference is.
 *
 * @experimental
 */
enum OutcomeKind: string
{
    /** A mail or SMS: the reference is its Message-ID without angle brackets, or the X-Signalbox-Send id as is. */
    case Message = 'message';

    /** A file dropped on the partner's storage: the reference is the dropped file's basename ("orders-20261129-0109.csv"). */
    case File = 'file';

    /** An API call answered later: the reference is the partner's job id as returned to the call. */
    case Call = 'call';
}
