<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DeliveryServicesApi\Api\Data;

/**
 * What a delivery rule does when it matches: an action type and its parameters
 *
 * What the amount and the threshold mean is the knowledge of the action type named by `type`; the type validates
 * them when the catalogue is written and refuses what it cannot understand.
 *
 * @api
 */
interface ActionInterface
{
    public const string TYPE = 'type';
    public const string AMOUNT = 'amount';
    public const string THRESHOLD = 'threshold';

    /**
     * Get the code of the action type that applies this action
     *
     * @return string Empty when not set
     */
    public function getType(): string;

    /**
     * Set the code of the action type that applies this action
     *
     * @param string $type
     * @return $this
     */
    public function setType(string $type): static;

    /**
     * Get the amount the action works with, in the website's base currency or as a percentage
     *
     * @return float|null Null for an action type that takes no amount
     */
    public function getAmount(): ?float;

    /**
     * Set the amount the action works with
     *
     * @param float|null $amount
     * @return $this
     */
    public function setAmount(?float $amount): static;

    /**
     * Get the threshold the action works with, for an action type that takes one
     *
     * @return float|null Null for an action type that takes no threshold
     */
    public function getThreshold(): ?float;

    /**
     * Set the threshold the action works with
     *
     * @param float|null $threshold
     * @return $this
     */
    public function setThreshold(?float $threshold): static;
}
