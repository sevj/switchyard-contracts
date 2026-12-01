<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Reference;

/**
 * The state of a referenced object, shown next to its link: "running" for a Fluxx run still going.
 */
final readonly class ReferenceState
{
    /**
     * @param string $label already translated, a word or two: "running", "failed"
     */
    public function __construct(
        public string $label,
        public Tone $tone = Tone::Neutral,
    ) {
    }
}
