<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DeliveryServicesApi\Api\Engine;

/**
 * The delivery promise of a service at order time: when the order is dispatched and when it is delivered
 *
 * An immutable value: it is created with its data and only read afterwards.
 *
 * @api
 */
interface PromiseInterface
{
    /**
     * Get the date the order is dispatched on
     *
     * @return \DateTimeImmutable In the store's local time
     */
    public function getDispatchDate(): \DateTimeImmutable;

    /**
     * Get the date the order is delivered on
     *
     * @return \DateTimeImmutable In the store's local time
     */
    public function getDeliveryDate(): \DateTimeImmutable;
}
