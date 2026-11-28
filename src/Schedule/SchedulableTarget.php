<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Schedule;

/**
 * Something a product or the host lets operators schedule: a workflow, a command marked safe to schedule.
 */
final readonly class SchedulableTarget
{
    /**
     * @param string                $id         stable and prefixed by the product id: "fluxx.workflow.catalog_sync"
     * @param list<TargetParameter> $parameters
     * @param string|null           $permission the permission the operator needs to schedule it
     */
    public function __construct(
        public string $id,
        public string $label,
        public array $parameters = [],
        public ?string $permission = null,
        public ?string $description = null,
    ) {
    }
}
