<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Partner;

/**
 * One product's part of a partner page.
 *
 * @experimental
 */
final readonly class PartnerSection
{
    /**
     * @param string             $title  already translated: "Inbound", "Outbound calls"
     * @param PartnerTone        $tone   the worst of the section
     * @param list<PartnerFact>  $facts  label and value lines, already translated, about six at most
     * @param list<PartnerIssue> $issues what needs attention: expiring access, a missed file, an open problem
     * @param string|null        $url    the product's own page for this partner
     * @param list<int>|null     $trend  an optional small series (calls per 5 minutes over an hour), drawn as a sparkline
     */
    public function __construct(
        public string $title,
        public PartnerTone $tone = PartnerTone::Neutral,
        public array $facts = [],
        public array $issues = [],
        public ?string $url = null,
        public ?array $trend = null,
    ) {
    }
}
