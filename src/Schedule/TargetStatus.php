<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Schedule;

enum TargetStatus: string
{
    case Running = 'running';
    case Succeeded = 'succeeded';
    case Failed = 'failed';
    case Cancelled = 'cancelled';

    public function isFinished(): bool
    {
        return self::Running !== $this;
    }
}
