<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DeliveryServicesApi\Api\Engine;

/**
 * A delivery service offered for a basket: its price, its delivery promise, its title template and the service's
 * group title and short title
 *
 * An immutable value: it is created with its data and only read afterwards.
 *
 * @api
 */
interface OfferInterface
{
    /**
     * Get the code of the offered service
     *
     * @return string
     */
    public function getServiceCode(): string;

    /**
     * Get the service's customer-facing title template, its date placeholders not yet filled in
     *
     * @return string
     */
    public function getTitleTemplate(): string;

    /**
     * Get the service's buyer-facing heading shared by the services of one delivery speed
     *
     * @return string Empty when the service belongs to no group
     */
    public function getGroupTitle(): string;

    /**
     * Get the service's buyer-facing name without dates, for lists where the dated title does not fit
     *
     * @return string Empty when the service has none
     */
    public function getShortTitle(): string;

    /**
     * Get the delivery price, never below zero
     *
     * @return int Pence (minor units) of the website's base currency, excluding tax
     */
    public function getPricePence(): int;

    /**
     * Get the delivery promise
     *
     * @return PromiseInterface
     */
    public function getPromise(): PromiseInterface;

    /**
     * Get the service's position among the offers; a lower number comes first
     *
     * @return int
     */
    public function getSortOrder(): int;
}
