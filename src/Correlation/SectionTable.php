<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Correlation;

/**
 * The table of an object section: the calls of a run by step and partner.
 *
 * @experimental
 */
final readonly class SectionTable
{
    /**
     * @param list<SectionColumn> $columns
     * @param list<SectionRow>    $rows    each with one cell per column
     */
    public function __construct(
        public array $columns,
        public array $rows = [],
    ) {
        if ([] === $columns) {
            throw new \InvalidArgumentException('A section table needs at least one column.');
        }
        foreach ($rows as $index => $row) {
            if (\count($row->cells) !== \count($columns)) {
                throw new \InvalidArgumentException(\sprintf('Row %d of a section table has %d cells for %d columns.', $index, \count($row->cells), \count($columns)));
            }
        }
    }
}
