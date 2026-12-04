<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DeliveryServicesApi\Api\Data;

/**
 * One destination pattern of a zone: a country and a postcode pattern within it
 *
 * @api
 */
interface ZonePatternInterface
{
    public const string COUNTRY_ID = 'country_id';
    public const string PATTERN = 'pattern';

    /**
     * Get the country the pattern applies to
     *
     * @return string ISO 3166-1 alpha-2 code; empty when not set
     */
    public function getCountryId(): string;

    /**
     * Set the country the pattern applies to
     *
     * @param string $countryId ISO 3166-1 alpha-2 code
     * @return $this
     */
    public function setCountryId(string $countryId): static;

    /**
     * Get the postcode pattern a destination in that country must match
     *
     * @return string Empty when not set
     */
    public function getPattern(): string;

    /**
     * Set the postcode pattern a destination in that country must match
     *
     * @param string $pattern
     * @return $this
     */
    public function setPattern(string $pattern): static;
}
