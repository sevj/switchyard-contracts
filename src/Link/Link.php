<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Link;

/**
 * One exchange the application has: from one end to another, of one kind. Declared by a product (from its
 * configuration or its building blocks) or by the host (an attribute in its code).
 *
 * @experimental
 */
final readonly class Link
{
    public const string HOST = 'host';

    /**
     * @param string      $declaredBy the product that declares it, or Link::HOST for an attribute in the host's code
     * @param string|null $label      a short note shown with the link ("every 2 minutes", "by mail"), not translated
     */
    public function __construct(
        public LinkEnd $from,
        public LinkEnd $to,
        public LinkKind $kind,
        public string $declaredBy,
        public ?string $label = null,
    ) {
        if ($from->equals($to)) {
            throw new \InvalidArgumentException(\sprintf('A link goes from one end to another: "%s" twice.', $from));
        }
    }

    /**
     * "from|kind|to": the same link declared twice, or declared and seen, has the same key.
     */
    public function key(): string
    {
        return $this->from.'|'.$this->kind->value.'|'.$this->to;
    }
}
