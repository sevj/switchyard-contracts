<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Signal;

/**
 * Where to create an alert rule, offered by the alerting product (Flagman), so that another product can put a
 * "Create an alert" link next to what it shows: a workflow, an API, a job. A product that finds no service
 * implementing it shows no link.
 *
 * @experimental
 */
interface AlertRuleLinkInterface
{
    /**
     * The address of a new rule on $alertType, pre-filled with $attributes (attributes of that type, by name:
     * ['workflow' => 'catalog_sync']). An attribute the type does not declare is ignored. Null when the type is
     * unknown or when the current user may not create rules.
     *
     * @param array<string, string> $attributes
     */
    public function newRuleUrl(string $alertType, array $attributes = []): ?string;
}
