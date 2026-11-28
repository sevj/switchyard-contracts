<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Signal;

/**
 * @experimental Until an alerting product ships on them, these contracts may change in a minor version.
 */
interface AlertTypeProviderInterface
{
    /**
     * What this product can emit, with the current choices of each attribute. Asked when a rule is edited.
     *
     * @return list<AlertType>
     */
    public function alertTypes(): array;
}
