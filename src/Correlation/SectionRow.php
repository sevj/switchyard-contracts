<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Correlation;

use Switchyard\Contracts\Reference\Tone;

/**
 * @experimental
 */
final readonly class SectionRow
{
    /**
     * @param list<SectionCell> $cells
     * @param Tone              $tone  the row's tint: bad for a step whose calls failed
     */
    public function __construct(
        public array $cells,
        public Tone $tone = Tone::Neutral,
    ) {
    }
}
