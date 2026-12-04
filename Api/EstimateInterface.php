<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DeliveryServicesApi\Api;

use Hryvinskyi\DeliveryServicesApi\Api\Data\EstimateRequestInterface;

/**
 * Estimates the delivery services offered for a basket of products sent to a destination
 *
 * @api
 */
interface EstimateInterface
{
    /**
     * Get the delivery services offered for the basket, each with its price and delivery promise
     *
     * @param \Hryvinskyi\DeliveryServicesApi\Api\Data\EstimateRequestInterface $request
     * @return \Hryvinskyi\DeliveryServicesApi\Api\Data\EstimateOfferInterface[] Sorted by sort order, then price,
     *     then service code; empty when no service is offered
     * @throws \Magento\Framework\Exception\InputException Carrying every problem of the request
     */
    public function estimate(EstimateRequestInterface $request): array;
}
