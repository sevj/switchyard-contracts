<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Digest;

use Switchyard\Contracts\Correlation\SectionCard;
use Switchyard\Contracts\Correlation\SectionFact;
use Switchyard\Contracts\Correlation\SectionTable;
use Switchyard\Contracts\Reference\Tone;

/**
 * One product's part of a digest, as data: the digest draws it with the suite's email components, so every
 * section looks alike whichever product gives it. Texts are already translated in the locale asked for, values
 * already formatted.
 *
 * @experimental Until the digests ship, these contracts may change in a minor version.
 */
final readonly class DigestSection
{
    /**
     * @param string            $title    "Runs"
     * @param Tone              $tone     the worst of the section: what the digest's own tone is made of
     * @param int|null          $count    shown next to the title: 1284
     * @param list<SectionFact> $facts    the section's figures: "Failed · 9"
     * @param list<SectionCard> $cards    one per partner, per endpoint…
     * @param SectionTable|null $table    what needs a look, a few rows
     * @param string|null       $url      absolute: the product's own screen for the period
     * @param string|null       $urlLabel "All runs"
     */
    public function __construct(
        public string $title,
        public Tone $tone = Tone::Neutral,
        public ?int $count = null,
        public array $facts = [],
        public array $cards = [],
        public ?SectionTable $table = null,
        public ?string $url = null,
        public ?string $urlLabel = null,
    ) {
    }
}
