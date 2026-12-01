<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Correlation;

/**
 * A small series drawn as bars: a run's calls per 30 seconds, with the part held by the quota highlighted.
 *
 * @experimental
 */
final readonly class SectionSeries
{
    /**
     * @param list<int>   $values      one per point, oldest first
     * @param list<int>   $highlighted the highlighted part of each point, none when empty
     * @param string|null $from        already formatted, under the first point: "10:02"
     * @param string|null $to          already formatted, under the last point: "now"
     * @param string|null $caption     already translated: "calls per 30 s · highlighted: held by the quota"
     */
    public function __construct(
        public array $values,
        public array $highlighted = [],
        public ?string $from = null,
        public ?string $to = null,
        public ?string $caption = null,
    ) {
        foreach ($values as $value) {
            if ($value < 0) {
                throw new \InvalidArgumentException(\sprintf('A series cannot hold a negative value, %d given.', $value));
            }
        }
        if ([] === $highlighted) {
            return;
        }
        if (\count($highlighted) !== \count($values)) {
            throw new \InvalidArgumentException(\sprintf('A series highlights each of its points or none: %d values, %d highlighted.', \count($values), \count($highlighted)));
        }
        foreach ($highlighted as $index => $part) {
            if ($part < 0 || $part > $values[$index]) {
                throw new \InvalidArgumentException(\sprintf('The highlighted part of point %d must be between 0 and its value %d, %d given.', $index, $values[$index], $part));
            }
        }
    }

    public function max(): int
    {
        return [] === $this->values ? 0 : max($this->values);
    }
}
