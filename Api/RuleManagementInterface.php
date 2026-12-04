<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DeliveryServicesApi\Api;

use Hryvinskyi\DeliveryServicesApi\Api\Data\ImportResultInterface;
use Hryvinskyi\DeliveryServicesApi\Api\Data\RuleInterface;

/**
 * Reads, writes and deletes one delivery rule of the catalogue at a time
 *
 * A write goes through the same validation as a catalogue import and is reported the same way.
 *
 * Over the web API the source is always the calling token's own (an integration's normalised name), whatever the
 * request names, and a caller may change or delete only the entries its source owns: touching an entry another
 * source owns, `admin` included, is refused with HTTP 403 unless the token may manage every source. Web API
 * writes are refused on the asynchronous and bulk paths. The admin panel and in-process callers are not limited
 * by ownership.
 *
 * @api
 */
interface RuleManagementInterface
{
    /**
     * Create or replace the delivery rule with the given code
     *
     * @param string $code The rule code; a rule whose own code differs from it is refused
     * @param \Hryvinskyi\DeliveryServicesApi\Api\Data\RuleInterface $rule
     * @param string|null $source Who owns the rule after the write; null keeps the stored rule's owner, and makes
     *     a new rule owned by `admin`
     * @return \Hryvinskyi\DeliveryServicesApi\Api\Data\ImportResultInterface
     * @throws \Magento\Framework\Exception\InputException Carrying every validation error of the rule, or when
     *     the source named is `admin`, which only the admin panel writes under, by naming none
     * @throws \Magento\Framework\Webapi\Exception Over the web API only, with HTTP 403, when the write would touch an
     *     entry another source owns and the caller may not manage every source
     */
    public function put(string $code, RuleInterface $rule, ?string $source = null): ImportResultInterface;

    /**
     * Get the delivery rule with the given code
     *
     * @param string $code
     * @return \Hryvinskyi\DeliveryServicesApi\Api\Data\RuleInterface
     * @throws \Magento\Framework\Exception\NoSuchEntityException When no rule has the code
     */
    public function get(string $code): RuleInterface;

    /**
     * Delete the delivery rule with the given code
     *
     * @param string $code
     * @return \Hryvinskyi\DeliveryServicesApi\Api\Data\ImportResultInterface
     * @throws \Magento\Framework\Exception\NoSuchEntityException When no rule has the code
     * @throws \Magento\Framework\Webapi\Exception Over the web API only, with HTTP 403, when the write would touch an
     *     entry another source owns and the caller may not manage every source
     */
    public function delete(string $code): ImportResultInterface;
}
