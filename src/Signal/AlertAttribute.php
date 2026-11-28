<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Signal;

/**
 * An attribute of an alert type that rules may filter on, with the values a rule editor offers.
 *
 * @experimental Until an alerting product ships on them, these contracts may change in a minor version.
 */
final readonly class AlertAttribute
{
    /**
     * @param string       $label   a translation key in the alert type's domain
     * @param list<string> $choices the known values now (workflows, endpoints…); empty when any value is free text
     */
    public function __construct(
        public string $name,
        public string $label,
        public array $choices = [],
    ) {
    }
}
