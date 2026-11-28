<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Signal;

use Switchyard\Contracts\Reference\ObjectReference;

/**
 * Where a subject stands now for a state alert type: "credentials refused for partner salesforce", or a measure
 * such as "5xx rate of GET /catalog/products is 7.9" that a rule compares with its own threshold.
 *
 * @experimental Until an alerting product ships on them, these contracts may change in a minor version.
 */
final readonly class SignalState
{
    /**
     * @param string                               $type       an alert type id of kind state: "fluxx.worker.none"
     * @param string                               $message    one line, in English, for people
     * @param array<string, string|int|float|bool> $attributes what rules filter on
     * @param float|null                           $value      the current value when the alert type has a measure, else null
     * @param \DateTimeImmutable|null              $since      when the subject entered this condition, when the product knows it
     */
    public function __construct(
        public string $type,
        public ObjectReference $subject,
        public string $message,
        public array $attributes = [],
        public ?float $value = null,
        public ?\DateTimeImmutable $since = null,
    ) {
        AlertType::assertId($type);
    }
}
