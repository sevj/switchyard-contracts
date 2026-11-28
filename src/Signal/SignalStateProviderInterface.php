<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Signal;

/**
 * @experimental Until an alerting product ships on them, these contracts may change in a minor version.
 */
interface SignalStateProviderInterface
{
    /**
     * The states worth knowing now, asked again at every evaluation (about once a minute): every subject in a bad
     * condition for a plain state type, and the current value of every watched subject for a type with a measure.
     * A subject missing from the result is back to normal.
     *
     * @return iterable<SignalState>
     */
    public function states(): iterable;
}
