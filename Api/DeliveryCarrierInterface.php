<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DeliveryServicesApi\Api;

/**
 * Names the delivery-services carrier for code that must recognise its shipping methods
 *
 * The carrier's methods are the catalogue's delivery services: the shipping method code of a service is
 * `CODE . '_' . <service code>`, so every method of this carrier starts with `METHOD_PREFIX`.
 *
 * The carrier code holds no underscore on purpose: Magento splits a shipping method code into carrier and
 * method on its first underscore, and a service code may itself contain underscores.
 *
 * @api
 */
interface DeliveryCarrierInterface
{
    /**
     * The carrier code of the delivery-services carrier
     */
    public const string CODE = 'deliveryservices';

    /**
     * The start every shipping method code of this carrier shares
     */
    public const string METHOD_PREFIX = self::CODE . '_';
}
