<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Schedule;

enum ParameterType: string
{
    case String = 'string';
    case Integer = 'integer';
    case Boolean = 'boolean';
    case Date = 'date';
    case Choice = 'choice';
}
