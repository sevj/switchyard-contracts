<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Signal;

enum Severity: string
{
    case Info = 'info';
    case Warning = 'warning';
    case Critical = 'critical';
}
