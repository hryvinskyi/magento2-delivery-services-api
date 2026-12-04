<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DeliveryServicesApi\Api\Condition;

/**
 * Tells whether an operator of a condition type compares with a list of values or with a single value
 *
 * For an editor that offers one value field per condition and has to know whether to fill the condition's `values`
 * or its `value`. The condition type remains the judge: it refuses the wrong shape when the catalogue is written.
 *
 * @api
 */
interface ConditionValueShapeInterface
{
    /**
     * Check whether an operator compares with a list of values
     *
     * @param string $type Condition type code
     * @param string $operator One of the operators the type offers
     * @return bool True for `values`, false for the single `value`; false for an operator no type offers
     */
    public function takesValueList(string $type, string $operator): bool;
}
