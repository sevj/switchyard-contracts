<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Correlation;

use Switchyard\Contracts\Reference\Tone;

/**
 * One short fact about what a unit of work caused in a product: "hubspot 952 calls", "12 held by the quota".
 *
 * @experimental
 */
final readonly class CausedFact
{
    /**
     * @param string      $text already translated, a few words
     * @param string|null $url  the product's page that lists what the fact counts
     */
    public function __construct(
        public string $text,
        public Tone $tone = Tone::Neutral,
        public ?string $url = null,
    ) {
    }
}
