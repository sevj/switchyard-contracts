<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Signal;

/**
 * A kind of signal a product can emit, as an alert rule editor lists it.
 *
 * @experimental Until an alerting product ships on them, these contracts may change in a minor version.
 */
final readonly class AlertType
{
    /**
     * @param string               $id                stable and prefixed by the product id: "fluxx.run.failed"
     * @param string               $label             a translation key in $translationDomain
     * @param list<AlertAttribute> $attributes
     * @param Measure|null         $measure           for a state type whose states carry a value compared with a threshold
     * @param Severity             $suggestedSeverity proposed when a rule is created from this type
     */
    public function __construct(
        public string $id,
        public SignalKind $kind,
        public string $label,
        public string $translationDomain,
        public array $attributes = [],
        public ?Measure $measure = null,
        public Severity $suggestedSeverity = Severity::Warning,
        public ?string $description = null,
    ) {
        self::assertId($id);
        if (null !== $measure && SignalKind::State !== $kind) {
            throw new \InvalidArgumentException(\sprintf('Only a state alert type can have a measure, "%s" is an event type.', $id));
        }
    }

    public function product(): string
    {
        return explode('.', $this->id, 2)[0];
    }

    /**
     * @internal
     */
    public static function assertId(string $id): void
    {
        if (1 !== preg_match('/^[a-z][a-z0-9_]*(\.[a-z][a-z0-9_]*)+$/', $id)) {
            throw new \InvalidArgumentException(\sprintf('An alert type id is dot-separated lower-case words prefixed by the product id, "%s" given.', $id));
        }
    }
}
