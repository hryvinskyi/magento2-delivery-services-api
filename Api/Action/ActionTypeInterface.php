<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DeliveryServicesApi\Api\Action;

use Hryvinskyi\DeliveryServicesApi\Api\Data\ActionInterface;
use Hryvinskyi\DeliveryServicesApi\Api\Engine\EvaluationContextInterface;
use Hryvinskyi\DeliveryServicesApi\Api\Exception\InvalidCatalogueEntryException;

/**
 * A kind of action a delivery rule can take: it understands one action `type` and applies it in its phase
 *
 * An action is compiled once, when the catalogue is written and when the rule book is built, into a plain array
 * that survives a JSON round trip; it is then applied for each service the rule matched. The compiled array may
 * come back from a cache as decoded JSON (`2.0` becomes `2`), so every value is read back with an explicit cast.
 *
 * @api
 */
interface ActionTypeInterface
{
    /**
     * Get the action `type` value this action type handles
     *
     * @return string
     */
    public function getCode(): string;

    /**
     * Get the phase of a service's evaluation this action takes part in
     *
     * @return ActionPhase
     */
    public function getPhase(): ActionPhase;

    /**
     * Validate an action and compile it into a plain array
     *
     * @param ActionInterface $action An action whose `type` is this type's code
     * @return array<string, mixed> JSON-serialisable; holds no object
     * @throws InvalidCatalogueEntryException With a translated sentence naming the problem: a missing, extra or
     *     out-of-range amount or threshold
     */
    public function compile(ActionInterface $action): array;

    /**
     * Apply a compiled action to the price of the service being evaluated
     *
     * Never called in the availability phase, where a matching rule simply hides the service. In the price phase
     * the given price is zero.
     *
     * @param array<string,mixed> $compiled What this type's compile() returned, possibly after a JSON round trip
     * @param int $pricePence The price so far, in pence of the website's base currency
     * @param EvaluationContextInterface $context
     * @return int The new price, in pence
     */
    public function apply(array $compiled, int $pricePence, EvaluationContextInterface $context): int;
}
