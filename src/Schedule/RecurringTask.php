<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Schedule;

/**
 * A maintenance task a product needs run regularly, which a scheduler runs instead of a host crontab.
 */
final readonly class RecurringTask
{
    /**
     * @param string $id       stable and prefixed by the product id: "fluxx.prune_runs"
     * @param string $command  the console command line to run: "fluxx:prune:runs --older-than=30"
     * @param string $schedule a cron expression ("0 3 * * *") or an interval ("5 minutes", "PT5M")
     */
    public function __construct(
        public string $id,
        public string $label,
        public string $command,
        public string $schedule,
        public bool $enabledByDefault = true,
        public ?string $description = null,
    ) {
    }
}
