<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DeliveryServicesApi\Api\Condition;

/**
 * Lists the values an `item_attribute` condition can compare for a product attribute with a fixed list of options
 *
 * For an editor that offers those values to pick from. They are the values the condition reads off the basket's
 * products, so a value picked here is one the condition can match.
 *
 * @api
 */
interface ItemAttributeValuesInterface
{
    /**
     * Get the values of an attribute's options, in the attribute's option order
     *
     * @param string $attributeCode Product attribute code
     * @return list<string> Each value once; empty when the attribute has no fixed list of options, in which case its
     *     values are compared as they are stored
     */
    public function getValues(string $attributeCode): array;
}
