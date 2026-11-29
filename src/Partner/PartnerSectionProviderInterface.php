<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Partner;

/**
 * What a product knows about the partners it works with, shown as one section of the suite's partner
 * page (switchyard-kit). Register the service with the tag "switchyard.partner_section_provider".
 *
 * The same partner key names the same partner in every product (see PartnerKey). section() must be fast:
 * no remote call, a few queries, about six facts, so the page stays quick with five products.
 *
 * @experimental Until the suite's partner page has shipped for a while, these contracts may change in a minor version.
 */
interface PartnerSectionProviderInterface
{
    /**
     * The product this section belongs to: "tollbooth", "signalbox".
     */
    public function product(): string;

    /**
     * The partner keys this product knows, from its configuration or a DISTINCT query at most.
     *
     * @return iterable<string>
     */
    public function partnerKeys(): iterable;

    /**
     * What this product knows about the partner, or null when it does not know it.
     */
    public function section(string $partnerKey): ?PartnerSection;
}
