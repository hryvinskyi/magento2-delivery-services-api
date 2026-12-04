<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DeliveryServicesApi\Api\Data;

/**
 * One condition of a delivery rule: a type, an operator, and the value or values it compares with
 *
 * What the operator, the value, the values and the attribute mean is the knowledge of the condition type named
 * by `type`; the type validates them when the catalogue is written and refuses what it cannot understand.
 *
 * @api
 */
interface ConditionInterface
{
    public const string TYPE = 'type';
    public const string OPERATOR = 'operator';
    public const string VALUE = 'value';
    public const string VALUES = 'values';
    public const string ATTRIBUTE = 'attribute';

    /**
     * Get the code of the condition type that evaluates this condition
     *
     * @return string Empty when not set
     */
    public function getType(): string;

    /**
     * Set the code of the condition type that evaluates this condition
     *
     * @param string $type
     * @return $this
     */
    public function setType(string $type): static;

    /**
     * Get the operator, one of those the condition type offers
     *
     * @return string Empty when not set
     */
    public function getOperator(): string;

    /**
     * Set the operator
     *
     * @param string $operator
     * @return $this
     */
    public function setOperator(string $operator): static;

    /**
     * Get the single value an operator compares with
     *
     * @return string|null Null when the operator takes a list of values, or none
     */
    public function getValue(): ?string;

    /**
     * Set the single value an operator compares with
     *
     * @param string|null $value
     * @return $this
     */
    public function setValue(?string $value): static;

    /**
     * Get the list of values an operator compares with
     *
     * @return string[] Kept in the given order; empty when the operator takes a single value, or none
     */
    public function getValues(): array;

    /**
     * Set the list of values an operator compares with
     *
     * @param string[] $values Kept in the given order
     * @return $this
     */
    public function setValues(array $values): static;

    /**
     * Get the code of the product attribute the condition reads, for a condition type that reads one
     *
     * @return string|null Null for a condition type that reads no attribute
     */
    public function getAttribute(): ?string;

    /**
     * Set the code of the product attribute the condition reads
     *
     * @param string|null $attribute
     * @return $this
     */
    public function setAttribute(?string $attribute): static;
}
