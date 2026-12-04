<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DeliveryServicesApi\Api\Data;

/**
 * A request to estimate the delivery offers for a basket of products sent to a destination
 *
 * @api
 */
interface EstimateRequestInterface
{
    public const string WEBSITE_CODE = 'website_code';
    public const string CUSTOMER_GROUP_CODE = 'customer_group_code';
    public const string COUNTRY_ID = 'country_id';
    public const string POSTCODE = 'postcode';
    public const string ITEMS = 'items';
    public const string AT = 'at';

    /**
     * Get the code of the website the basket is bought on
     *
     * @return string Empty when not set
     */
    public function getWebsiteCode(): string;

    /**
     * Set the code of the website the basket is bought on
     *
     * @param string $websiteCode
     * @return $this
     */
    public function setWebsiteCode(string $websiteCode): static;

    /**
     * Get the code of the buyer's customer group
     *
     * @return string|null Null means a buyer who is not logged in
     */
    public function getCustomerGroupCode(): ?string;

    /**
     * Set the code of the buyer's customer group
     *
     * @param string|null $customerGroupCode Null means a buyer who is not logged in
     * @return $this
     */
    public function setCustomerGroupCode(?string $customerGroupCode): static;

    /**
     * Get the destination country
     *
     * @return string ISO 3166-1 alpha-2 code; empty when not set
     */
    public function getCountryId(): string;

    /**
     * Set the destination country
     *
     * @param string $countryId ISO 3166-1 alpha-2 code
     * @return $this
     */
    public function setCountryId(string $countryId): static;

    /**
     * Get the destination postcode
     *
     * @return string|null Null when unknown
     */
    public function getPostcode(): ?string;

    /**
     * Set the destination postcode
     *
     * @param string|null $postcode
     * @return $this
     */
    public function setPostcode(?string $postcode): static;

    /**
     * Get the basket lines
     *
     * @return \Hryvinskyi\DeliveryServicesApi\Api\Data\EstimateItemInterface[] Empty when not set
     */
    public function getItems(): array;

    /**
     * Set the basket lines
     *
     * @param \Hryvinskyi\DeliveryServicesApi\Api\Data\EstimateItemInterface[] $items
     * @return $this
     */
    public function setItems(array $items): static;

    /**
     * Get the moment the order would be placed at
     *
     * @return string|null ISO-8601 date and time; null means now
     */
    public function getAt(): ?string;

    /**
     * Set the moment the order would be placed at
     *
     * @param string|null $at ISO-8601 date and time; null means now
     * @return $this
     */
    public function setAt(?string $at): static;
}
