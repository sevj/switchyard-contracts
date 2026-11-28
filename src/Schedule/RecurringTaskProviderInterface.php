<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Schedule;

interface RecurringTaskProviderInterface
{
    /**
     * @return list<RecurringTask>
     */
    public function recurringTasks(): array;
}
