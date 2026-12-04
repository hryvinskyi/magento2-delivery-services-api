<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DeliveryServicesApi\Api;

use Hryvinskyi\DeliveryServicesApi\Api\Engine\DeliveryRequestInterface;
use Hryvinskyi\DeliveryServicesApi\Api\Engine\OfferInterface;

/**
 * Offers the delivery services of the catalogue for a basket, each with its price and delivery promise
 *
 * @api
 */
interface OfferEngineInterface
{
    /**
     * Get the delivery services offered for the basket
     *
     * A basket that simply has no offer gets an empty list; this never throws for it.
     *
     * @param DeliveryRequestInterface $request
     * @return list<OfferInterface> Sorted by sort order, then price, then service code
     */
    public function offers(DeliveryRequestInterface $request): array;
}
