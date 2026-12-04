<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DeliveryServicesApi\Api\Engine;

/**
 * One shippable line of a basket the offer engine prices delivery for
 *
 * An immutable value: it is created with its data and only read afterwards.
 *
 * @api
 */
interface DeliveryItemInterface
{
    /**
     * Get the id of the shipped product
     *
     * @return int
     */
    public function getProductId(): int;

    /**
     * Get the SKU of the shipped product
     *
     * @return string
     */
    public function getSku(): string;

    /**
     * Get the shippable units of this line, already multiplied by the quantity of its parent line
     *
     * @return float
     */
    public function getQty(): float;

    /**
     * Get the weight of one unit
     *
     * @return float|null Kilograms; null when the product has no weight
     */
    public function getUnitWeightKg(): ?float;

    /**
     * Get the value of the line after item discounts, excluding tax
     *
     * @return int Pence (minor units) of the website's base currency
     */
    public function getRowValuePence(): int;
}
