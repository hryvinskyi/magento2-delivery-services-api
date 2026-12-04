<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DeliveryServicesApi\Api\Condition;

/**
 * Lists the condition types a delivery rule can use, for consumers that only need to know what exists
 *
 * @api
 */
interface ConditionTypeRegistryInterface
{
    /**
     * Get the codes of every registered condition type
     *
     * @return list<string>
     */
    public function getCodes(): array;

    /**
     * Get the operators a condition type offers
     *
     * @param string $code Condition type code
     * @return list<string> Empty for a code no condition type is registered under
     */
    public function getOperators(string $code): array;
}
