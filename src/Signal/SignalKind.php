<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Signal;

enum SignalKind: string
{
    /** Something happened: dispatched once as a SignalEvent. */
    case Event = 'event';

    /** Something is in a condition now: reported as a SignalState each time states are asked. */
    case State = 'state';
}
