<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Signal;

use Switchyard\Contracts\Reference\ObjectReference;

/**
 * Something that happened in a product and may deserve an alert: "run 01JDZ4K7 failed". A product dispatches it
 * through the host's event dispatcher; when no alerting product is installed, nobody listens.
 *
 * @experimental Until an alerting product ships on them, these contracts may change in a minor version.
 */
final readonly class SignalEvent
{
    /**
     * @param string                               $type       an alert type id declared by the product: "fluxx.run.failed"
     * @param string                               $message    one line, in English, for people: "step push_erp failed: ERP timeout"
     * @param array<string, string|int|float|bool> $attributes what rules filter on: ['workflow' => 'orders_sync']
     */
    public function __construct(
        public string $type,
        public ObjectReference $subject,
        public string $message,
        public array $attributes = [],
        public ?\DateTimeImmutable $occurredAt = null,
    ) {
        AlertType::assertId($type);
    }
}
