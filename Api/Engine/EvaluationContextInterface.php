<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DeliveryServicesApi\Api\Engine;

/**
 * The read-only view of a basket a condition or an action sees while one delivery service is evaluated
 *
 * It answers for the whole basket and for the service being evaluated (its billable weight, its promise).
 * Money is in pence (minor units) of the website's base currency; weights in kilograms; lengths in centimetres.
 *
 * @api
 */
interface EvaluationContextInterface
{
    /**
     * Get the code of the service being evaluated
     *
     * @return string
     */
    public function getServiceCode(): string;

    /**
     * Get the actual weight of the basket
     *
     * @return float Kilograms; lines without a weight count as nothing
     */
    public function getWeightKg(): float;

    /**
     * Get the volumetric weight of the basket for a divisor
     *
     * @param int $divisor Cubic centimetres per kilogram
     * @return float Kilograms; lines without dimensions count as nothing
     */
    public function getVolumetricWeightKg(int $divisor): float;

    /**
     * Get the billable weight: the greater of the actual weight and the volumetric weight
     *
     * The volumetric weight uses the divisor of the service being evaluated, or the carrier's default divisor when
     * the service has none.
     *
     * @return float Kilograms
     */
    public function getBillableWeightKg(): float;

    /**
     * Get the weight of the heaviest single unit in the basket
     *
     * @return float Kilograms
     */
    public function getMaxItemWeightKg(): float;

    /**
     * Get the longest side of any single unit in the basket
     *
     * @return float Centimetres
     */
    public function getMaxItemLengthCm(): float;

    /**
     * Get the greatest length plus girth of any single unit in the basket
     *
     * Length plus girth is the longest side plus twice each of the other two.
     *
     * @return float Centimetres
     */
    public function getMaxItemGirthCm(): float;

    /**
     * Get the number of shippable units in the basket
     *
     * @return float
     */
    public function getUnitCount(): float;

    /**
     * Get the basket value after item discounts, excluding tax
     *
     * @return int Pence
     */
    public function getPackageValuePence(): int;

    /**
     * Get the basket subtotal before any discount, excluding tax
     *
     * @return int Pence
     */
    public function getSubtotalPence(): int;

    /**
     * Get the codes of every zone the destination lies in
     *
     * @return list<string>
     */
    public function getZoneCodes(): array;

    /**
     * Get the code of the buyer's customer group
     *
     * @return string|null Null when the group is unknown
     */
    public function getCustomerGroupCode(): ?string;

    /**
     * Get the moment the order is placed at
     *
     * @return \DateTimeImmutable In the store's local time
     */
    public function getOrderTime(): \DateTimeImmutable;

    /**
     * Get the delivery promise of the service being evaluated
     *
     * @return PromiseInterface
     */
    public function getPromise(): PromiseInterface;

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
     * this false.
     *
     * @return bool
     */
    public function isEveryLineFreeShipping(): bool;

    /**
     * Check whether any line of the basket has no weight
     *
     * @return bool
     */
    public function hasUnknownWeight(): bool;

    /**
     * Check whether any line of the basket has no dimensions
     *
     * @return bool
     */
    public function hasUnknownDimensions(): bool;

    /**
     * Get the SKUs of the basket's lines
     *
     * @return list<string>
     */
    public function getSkus(): array;

    /**
     * Get the value of a product attribute for every line of the basket
     *
     * The attribute must be one a condition declared it requires; the values come in line order.
     *
     * @param string $attributeCode
     * @return list<string|null> One entry per basket line; null where the product has no value
     */
    public function getAttributeValues(string $attributeCode): array;
}
