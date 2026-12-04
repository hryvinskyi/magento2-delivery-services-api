<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DeliveryServicesApi\Api\Engine;

/**
 * A basket, its buyer and its destination, as the offer engine needs them to offer delivery services
 *
 * An immutable value: it is created with its data and only read afterwards. Money is in pence (minor units) of
 * the website's base currency.
 *
 * @api
 */
interface DeliveryRequestInterface
{
    /**
     * Get the code of the website the basket is bought on
     *
     * @return string
     */
    public function getWebsiteCode(): string;

    /**
     * Get the id of the store view the basket is bought in
     *
     * @return int
     */
    public function getStoreId(): int;

    /**
     * Get the code of the buyer's customer group
     *
     * @return string|null Null when the group is unknown
     */
    public function getCustomerGroupCode(): ?string;

    /**
     * Get the destination country
     *
     * @return string ISO 3166-1 alpha-2 code
     */
    public function getCountryId(): string;

    /**
     * Get the destination postcode
     *
     * @return string|null Null when unknown
     */
    public function getPostcode(): ?string;

    /**
     * Get the shippable lines of the basket
     *
     * @return list<DeliveryItemInterface>
     */
    public function getItems(): array;

    /**
     * Get the basket value after item discounts, excluding tax
     *
     * @return int Pence
     */
    public function getPackageValuePence(): int;

    /**
     * Get the basket subtotal before any discount, excluding tax
     *
     * This is the amount a "free delivery over a given spend" rule usually means.
     *
     * @return int Pence
     */
    public function getSubtotalPence(): int;

    /**
     * Check whether a cart price rule made the basket's delivery free
     *
     * True when a rule freed the whole shipment, or when every shippable line was freed on its own.
     *
     * @return bool
     */
    public function isCartFreeShipping(): bool;

    /**
     * Check whether a cart price rule freed the delivery of every shippable line on its own
     *
     * Only each line's own flag counts; a rule that frees the whole shipment without flagging every line leaves
     * this false. A basket whose every line is freed is also a free-shipping basket.
     *
     * @return bool
     */
    public function isEveryLineFreeShipping(): bool;

    /**
     * Get the moment the order is placed at
     *
     * @return \DateTimeImmutable In the store's local time
     */
    public function getAt(): \DateTimeImmutable;
}
