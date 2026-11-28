<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Schedule;

/**
 * A parameter an operator may set when scheduling a target.
 */
final readonly class TargetParameter
{
    /**
     * @param list<string> $choices the allowed values of a choice parameter
     */
    public function __construct(
        public string $name,
        public string $label,
        public ParameterType $type = ParameterType::String,
        public bool $required = false,
        public string|int|bool|null $default = null,
        public array $choices = [],
    ) {
    }
}
