<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Signal;

/**
 * The value a state alert type reports, so that each rule sets its own threshold: "5xx rate, in %, worse above".
 *
 * @experimental Until an alerting product ships on them, these contracts may change in a minor version.
 */
final readonly class Measure
{
    /**
     * @param string $unit             shown next to values and thresholds: "%", "ms", "days"
     * @param bool   $higherIsWorse    true: alert above the threshold; false: alert below it (days before expiry)
     * @param float  $defaultThreshold proposed when a rule is created
     */
    public function __construct(
        public string $unit,
        public bool $higherIsWorse,
        public float $defaultThreshold,
    ) {
    }
}
