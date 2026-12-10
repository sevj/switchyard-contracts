<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Digest;

/**
 * A section a product can give to a digest, as the digest editor lists it.
 *
 * @experimental Until the digests ship, these contracts may change in a minor version.
 */
final readonly class DigestSectionType
{
    /**
     * @param string      $id          stable and prefixed by the product id: "fluxx.runs"
     * @param string      $label       a translation key in $translationDomain
     * @param string|null $description a translation key in $translationDomain: one line on what the section shows
     */
    public function __construct(
        public string $id,
        public string $label,
        public string $translationDomain,
        public ?string $description = null,
    ) {
        if (1 !== preg_match('/^[a-z][a-z0-9_]*(\.[a-z][a-z0-9_]*)+$/', $id)) {
            throw new \InvalidArgumentException(\sprintf('A digest section id is dot-separated lower-case words prefixed by the product id, "%s" given.', $id));
        }
    }

    public function product(): string
    {
        return explode('.', $this->id, 2)[0];
    }
}
