<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Outcome;

use Switchyard\Contracts\Partner\PartnerKey;
use Switchyard\Contracts\Reference\ObjectReference;

/**
 * A partner reports, after the fact, what became of something we sent it: a mail delivered or bounced,
 * "order processed" after a 202, an acknowledgement file next to the file we dropped.
 *
 * The inbound product (Tollbooth) dispatches it through the host's event dispatcher, or the host does from
 * its own code; the outbound product (Signalbox) listens, finds the send by partner and reference, and adds
 * the outcome to it. When nobody listens, nothing happens.
 *
 * One reception may carry many outcomes (an ack file with one line per order), and a replayed reception
 * dispatches its outcomes again: a consumer deduplicates on {@see self::key()}, and keeps a final status
 * ({@see OutcomeStatus::isFinal()}) over a later progress for the same send and item.
 *
 * @experimental Until an outbound product ships on it, this contract may change in a minor version.
 */
final readonly class DeferredOutcome
{
    /**
     * @param string                  $partner    the partner key, the same in every product ({@see PartnerKey})
     * @param string                  $reference  what the partner calls our send; per kind, see {@see OutcomeKind}
     * @param bool                    $permanent  failed only: trying again cannot help (hard bounce, refused)
     * @param string|null             $reason     the partner's words, one line: "mailbox does not exist", "unknown sku"
     * @param string|null             $code       the partner's code: "hard_bounce", "E042"
     * @param ObjectReference|null    $evidence   what carried it: tollbooth:reception:01JE…
     * @param \DateTimeImmutable|null $occurredAt when the partner says it happened; null for when it was received
     * @param OutcomeKind|null        $kind       which kind of send it answers; null lets the consumer look in each
     * @param string|null             $item       the record inside the send it is about: "48213", an order id on an ack line
     * @param string|null             $recipient  for a message to several people, the address it is about
     */
    public function __construct(
        public string $partner,
        public string $reference,
        public OutcomeStatus $status,
        public bool $permanent = false,
        public ?string $reason = null,
        public ?string $code = null,
        public ?ObjectReference $evidence = null,
        public ?\DateTimeImmutable $occurredAt = null,
        public ?OutcomeKind $kind = null,
        public ?string $item = null,
        public ?string $recipient = null,
    ) {
        if (!PartnerKey::isValid($partner)) {
            throw new \InvalidArgumentException(\sprintf('"%s" is not a partner key: a lower-case slug like "carrier".', $partner));
        }
        if ('' === trim($reference)) {
            throw new \InvalidArgumentException('A deferred outcome needs the reference of the send it answers.');
        }
        if ($permanent && OutcomeStatus::Failed !== $status) {
            throw new \InvalidArgumentException('Only a failed outcome can be permanent.');
        }
    }

    /**
     * What a consumer deduplicates on: the same evidence, send, item and status is the same outcome.
     */
    public function key(): string
    {
        return hash('sha256', implode("\0", [
            $this->partner,
            null === $this->evidence ? '' : (string) $this->evidence,
            $this->kind->value ?? '',
            $this->reference,
            $this->item ?? '',
            $this->recipient ?? '',
            $this->status->value,
        ]));
    }
}
