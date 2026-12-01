<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Correlation;

use Switchyard\Contracts\Reference\Tone;

/**
 * One product's part of another product's object page, as data: the page draws it.
 *
 * @experimental
 */
final readonly class ObjectSection
{
    /**
     * @param string            $title    already translated: "Partner calls"
     * @param Tone              $tone     the worst of the section, for the tab or heading that shows it
     * @param int|null          $count    shown next to the title: 1166
     * @param list<SectionCard> $cards    shown side by side: one per partner
     * @param SectionTable|null $table    shown under the cards
     * @param string|null       $url      the giving product's own page with everything
     * @param string|null       $urlLabel already translated: "All 1 166 sends in Signalbox"
     */
    public function __construct(
        public string $title,
        public Tone $tone = Tone::Neutral,
        public ?int $count = null,
        public array $cards = [],
        public ?SectionTable $table = null,
        public ?string $url = null,
        public ?string $urlLabel = null,
    ) {
        if (null !== $count && $count < 0) {
            throw new \InvalidArgumentException(\sprintf('The count of a section cannot be negative, %d given.', $count));
        }
    }
}
