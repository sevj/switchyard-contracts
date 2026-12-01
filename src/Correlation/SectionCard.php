<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Correlation;

use Switchyard\Contracts\Reference\Tone;

/**
 * A card of an object section: one partner of a run, with its figures and how its calls went over time.
 *
 * @experimental
 */
final readonly class SectionCard
{
    /**
     * @param string            $title    already translated: "hubspot"
     * @param string|null       $subtitle already translated: "api.hubapi.com · quota 100 / 10 s"
     * @param list<SectionFact> $facts    about four, shown as figures
     */
    public function __construct(
        public string $title,
        public ?string $subtitle = null,
        public array $facts = [],
        public ?SectionSeries $series = null,
        public Tone $tone = Tone::Neutral,
    ) {
    }
}
