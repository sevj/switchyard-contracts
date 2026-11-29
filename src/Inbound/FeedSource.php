<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Inbound;

use Switchyard\Contracts\Partner\PartnerKey;

/**
 * A source whose receptions are read in batches through {@see ReceptionFeedInterface}.
 *
 * @experimental
 */
final readonly class FeedSource
{
    /**
     * @param string $name    the source name, what claim() takes: "supplier_orders"
     * @param string $partner the partner key, the same in every product ({@see PartnerKey})
     * @param string $channel how its receptions arrive: "webhook", "files" or "mailbox"
     * @param int    $waiting receptions waiting to be claimed now
     */
    public function __construct(
        public string $name,
        public string $partner,
        public string $channel,
        public string $label,
        public int $waiting = 0,
    ) {
        if ('' === trim($name)) {
            throw new \InvalidArgumentException('A feed source needs a name.');
        }
        if (!PartnerKey::isValid($partner)) {
            throw new \InvalidArgumentException(\sprintf('"%s" is not a partner key: a lower-case slug like "carrier".', $partner));
        }
        if ($waiting < 0) {
            throw new \InvalidArgumentException('A feed source cannot have fewer than 0 receptions waiting.');
        }
    }
}
