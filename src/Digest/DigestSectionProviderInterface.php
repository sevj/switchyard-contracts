<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Digest;

/**
 * A product's sections of the digests: Fluxx's runs of the period, Signalbox's partner calls. A digest product
 * picks the services up by autoconfiguration; the giving product never depends on it.
 *
 * @experimental Until the digests ship, these contracts may change in a minor version.
 */
interface DigestSectionProviderInterface
{
    /**
     * The sections this product can give. Asked when a digest is edited.
     *
     * @return list<DigestSectionType>
     */
    public function digestSectionTypes(): array;

    /**
     * What happened during $period for the section $type (one of digestSectionTypes()), in $locale; null when there
     * is nothing to say, and the digest leaves the section out. Fast: local queries only, no remote call.
     */
    public function digestSection(string $type, DigestPeriod $period, string $locale): ?DigestSection;
}
