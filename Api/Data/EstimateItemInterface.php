<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DeliveryServicesApi\Api\Data;

/**
 * One line of a basket to estimate delivery for: a product SKU and its quantity
 *
 * @api
 */
interface EstimateItemInterface
{
    public const string SKU = 'sku';
    public const string QTY = 'qty';

    /**
     * Get the product SKU
     *
     * @return string Empty when not set
     */
    public function getSku(): string;

    /**
     * Set the product SKU
     *
     * @param string $sku
     * @return $this
     */
    public function setSku(string $sku): static;

    /**
     * Get the quantity of the product
     *
     * @return float Zero when not set
     */
    public function getQty(): float;

    /**
     * Set the quantity of the product
     *
     * @param float $qty
     * @return $this
     */
    public function setQty(float $qty): static;
}
