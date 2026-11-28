<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Signal;

/**
 * @experimental Until an alerting product ships on them, these contracts may change in a minor version.
 */
enum Severity: string
{
    case Info = 'info';
    case Warning = 'warning';
    case Critical = 'critical';
}
