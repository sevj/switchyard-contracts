<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Schedule;

use Switchyard\Contracts\Reference\ObjectReference;

interface SchedulableTargetProviderInterface
{
    /**
     * @return list<SchedulableTarget>
     */
    public function targets(): array;

    /**
     * Starts a target and returns a reference to what it started, or null when it finished at once with
     * nothing to follow. Throws when the target is unknown or a parameter is invalid.
     *
     * @param array<string, string|int|bool|null> $parameters
     * @param ObjectReference                     $cause      what started it, shown as "started by" next to the work
     */
    public function start(string $targetId, array $parameters, ObjectReference $cause): ?ObjectReference;

    /**
     * Where something this provider started stands, or null when it does not know the reference.
     * A scheduler polls it to know when the work it started is over.
     */
    public function status(ObjectReference $started): ?TargetStatus;
}
