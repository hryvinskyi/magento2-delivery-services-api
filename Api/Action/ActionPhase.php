<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DeliveryServicesApi\Api\Action;

/**
 * The phase of a delivery service's evaluation an action takes part in
 *
 * The phases run in this order for every service, however rules interleave by priority: availability (a matching
 * rule hides the service), price (the first matching rule sets the price), adjustment (matching rules change the
 * price in priority order), clamp (matching rules bound the price). The price never ends below zero.
 *
 * @api
 */
enum ActionPhase: string
{
    case Availability = 'availability';
    case Price = 'price';
    case Adjustment = 'adjustment';
    case Clamp = 'clamp';
}
