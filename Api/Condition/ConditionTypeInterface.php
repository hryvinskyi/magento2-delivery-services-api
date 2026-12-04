<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DeliveryServicesApi\Api\Condition;

use Hryvinskyi\DeliveryServicesApi\Api\Data\ConditionInterface;
use Hryvinskyi\DeliveryServicesApi\Api\Engine\EvaluationContextInterface;
use Hryvinskyi\DeliveryServicesApi\Api\Exception\InvalidCatalogueEntryException;

/**
 * A kind of condition a delivery rule can hold: it understands one condition `type` and evaluates it
 *
 * A condition is compiled once, when the catalogue is written and when the rule book is built, into a plain array
 * that survives a JSON round trip; it is then matched against each evaluation context. The compiled array may come
 * back from a cache as decoded JSON (`2.0` becomes `2`, an empty map becomes `[]`), so every value is read back
 * with an explicit cast.
 *
 * @api
 */
interface ConditionTypeInterface
{
    /**
     * Get the condition `type` value this condition type handles
     *
     * @return string
     */
    public function getCode(): string;

    /**
     * Get the operators this condition type offers
     *
     * @return list<string>
     */
    public function getOperators(): array;

    /**
     * Validate a condition and compile it into a plain array
     *
     * @param ConditionInterface $condition A condition whose `type` is this type's code
     * @return array<string, mixed> JSON-serialisable; holds no object
     * @throws InvalidCatalogueEntryException With a translated sentence naming the problem: an operator this
     *     type does not offer, a missing, extra or malformed value, or an attribute it cannot read
     */
    public function compile(ConditionInterface $condition): array;

    /**
     * Check whether a compiled condition holds for the service being evaluated
     *
     * @param array<string,mixed> $compiled What this type's compile() returned, possibly after a JSON round trip
     * @param EvaluationContextInterface $context
     * @return bool
     */
    public function matches(array $compiled, EvaluationContextInterface $context): bool;

    /**
     * Get the other catalogue entries a compiled condition refers to
     *
     * The catalogue writer refuses a condition whose references do not exist after the write.
     *
     * @param array<string,mixed> $compiled What this type's compile() returned
     * @return array<string, list<string>> Codes keyed by entity type, one of the `ENTITY_*` values of
     *     {@see \Hryvinskyi\DeliveryServicesApi\Api\Data\ImportItemResultInterface}, e.g. `['zone' => ['mainland']]`;
     *     empty when the condition refers to nothing
     */
    public function getReferences(array $compiled): array;

    /**
     * Get the product attributes a compiled condition reads, so they are loaded with the basket's products
     *
     * @param array<string,mixed> $compiled What this type's compile() returned
     * @return list<string> Attribute codes; empty when the condition reads none
     */
    public function getRequiredAttributeCodes(array $compiled): array;
}
