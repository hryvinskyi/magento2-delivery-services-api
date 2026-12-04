<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DeliveryServicesApi\Api\Data;

/**
 * A delivery service offered for an estimated basket: its rendered title, price and delivery promise
 *
 * @api
 */
interface EstimateOfferInterface
{
    public const string SERVICE_CODE = 'service_code';
    public const string TITLE = 'title';
    public const string GROUP_TITLE = 'group_title';
    public const string SHORT_TITLE = 'short_title';
    public const string PRICE = 'price';
    public const string DISPATCH_DATE = 'dispatch_date';
    public const string DELIVERY_DATE = 'delivery_date';

    /**
     * Get the code of the offered service
     *
     * @return string
     */
    public function getServiceCode(): string;

    /**
     * Set the code of the offered service
     *
     * @param string $serviceCode
     * @return $this
     */
    public function setServiceCode(string $serviceCode): static;

    /**
     * Get the customer-facing title, with the promise's dates filled in
     *
     * @return string
     */
    public function getTitle(): string;

    /**
     * Set the customer-facing title
     *
     * @param string $title
     * @return $this
     */
    public function setTitle(string $title): static;

    /**
     * Get the service's buyer-facing heading shared by the services of one delivery speed
     *
     * @return string Empty when the service belongs to no group
     */
    public function getGroupTitle(): string;

    /**
     * Set the service's buyer-facing heading shared by the services of one delivery speed
     *
     * @param string $groupTitle Empty when the service belongs to no group
     * @return $this
     */
    public function setGroupTitle(string $groupTitle): static;

    /**
     * Get the service's buyer-facing name without dates, for lists where the dated title does not fit
     *
     * @return string Empty when the service has none
     */
    public function getShortTitle(): string;

    /**
     * Set the service's buyer-facing name without dates
     *
     * @param string $shortTitle Empty when the service has none
     * @return $this
     */
    public function setShortTitle(string $shortTitle): static;

    /**
     * Get the delivery price in the website's base currency, excluding tax
     *
     * @return float
     */
    public function getPrice(): float;

    /**
     * Set the delivery price
     *
     * @param float $price In the website's base currency, excluding tax
     * @return $this
     */
    public function setPrice(float $price): static;

    /**
     * Get the date the order would be dispatched on
     *
     * @return string `Y-m-d`
     */
    public function getDispatchDate(): string;

    /**
     * Set the date the order would be dispatched on
     *
     * @param string $dispatchDate `Y-m-d`
     * @return $this
     */
    public function setDispatchDate(string $dispatchDate): static;

    /**
     * Get the date the order would be delivered on
     *
     * @return string `Y-m-d`
     */
    public function getDeliveryDate(): string;

    /**
     * Set the date the order would be delivered on
     *
     * @param string $deliveryDate `Y-m-d`
     * @return $this
     */
    public function setDeliveryDate(string $deliveryDate): static;
}
