<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Reference;

/**
 * Names an object of a Switchyard product, so another product can link to it without knowing its routes:
 * "fluxx:run:01JDZ4K7", "headway:execution:01JDZ3V8".
 */
final readonly class ObjectReference implements \Stringable
{
    public function __construct(
        public string $product,
        public string $type,
        public string $id,
    ) {
        foreach (['product' => $product, 'type' => $type] as $name => $value) {
            if (1 !== preg_match('/^[a-z][a-z0-9_]*$/', $value)) {
                throw new \InvalidArgumentException(\sprintf('The %s of a reference is one lower-case word, "%s" given.', $name, $value));
            }
        }
        if ('' === $id) {
            throw new \InvalidArgumentException('The id of a reference cannot be empty.');
        }
    }

    public static function fromString(string $reference): self
    {
        $parts = explode(':', $reference, 3);
        if (3 !== \count($parts)) {
            throw new \InvalidArgumentException(\sprintf('"%s" is not a reference: expected "product:type:id".', $reference));
        }

        return new self(...$parts);
    }

    public function equals(self $other): bool
    {
        return $this->product === $other->product && $this->type === $other->type && $this->id === $other->id;
    }

    public function __toString(): string
    {
        return $this->product.':'.$this->type.':'.$this->id;
    }
}
