<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Correlation;

use Switchyard\Contracts\Reference\Tone;

/**
 * A figure of a section card: "Held · 12".
 *
 * @experimental
 */
final readonly class SectionFact
{
    /**
     * @param string $label already translated: "Held"
     * @param string $value already formatted: "12", "489 ms"
     */
    public function __construct(
        public string $label,
        public string $value,
        public Tone $tone = Tone::Neutral,
    ) {
    }
}
