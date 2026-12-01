<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Correlation;

use Switchyard\Contracts\Reference\Tone;

/**
 * @experimental
 */
final readonly class SectionCell
{
    /**
     * @param string      $text already translated and formatted: "hubspot_company_write", "418", "512 ms"
     * @param string|null $url  makes the cell a link: "418 sends"
     */
    public function __construct(
        public string $text,
        public ?string $url = null,
        public Tone $tone = Tone::Neutral,
    ) {
    }
}
