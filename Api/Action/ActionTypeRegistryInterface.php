<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DeliveryServicesApi\Api\Action;

/**
 * Lists the action types a delivery rule can use, for consumers that only need to know what exists
 *
 * @api
 */
interface ActionTypeRegistryInterface
{
    /**
     * Get the codes of every registered action type
     *
     * @return list<string>
     */
    public function getCodes(): array;

    /**
     * Get the phase an action type takes part in
     *
     * @param string $code Action type code
     * @return ActionPhase|null Null for a code no action type is registered under
     */
    public function getPhase(string $code): ?ActionPhase;
}
