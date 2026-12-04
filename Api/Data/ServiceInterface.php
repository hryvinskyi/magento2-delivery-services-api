<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DeliveryServicesApi\Api\Data;

/**
 * A delivery service of the catalogue: one sellable delivery option, offered as one shipping method
 *
 * The service is addressed by its code everywhere; zones and calendars are referenced by their codes, websites
 * and customer groups by their Magento codes. A REST caller may leave any field out: a getter answers with the
 * empty value of its type (`''`, `0`, `false`, `[]`, or `null` where the field is nullable), and the catalogue
 * writer reports every required field that is missing.
 *
 * @api
 */
interface ServiceInterface
{
    public const string CODE = 'code';
    public const string NAME = 'name';
    public const string TITLE = 'title';
    public const string GROUP_TITLE = 'group_title';
    public const string SHORT_TITLE = 'short_title';
    public const string IS_ACTIVE = 'is_active';
    public const string SORT_ORDER = 'sort_order';
    public const string WEBSITE_CODES = 'website_codes';
    public const string CUSTOMER_GROUP_CODES = 'customer_group_codes';
    public const string ZONE_CODES = 'zone_codes';
    public const string CUTOFF_TIME = 'cutoff_time';
    public const string DISPATCH_WEEKDAYS = 'dispatch_weekdays';
    public const string DELIVERY_WEEKDAYS = 'delivery_weekdays';
    public const string TRANSIT_DAYS = 'transit_days';
    public const string DISPATCH_CALENDAR_CODES = 'dispatch_calendar_codes';
    public const string DELIVERY_CALENDAR_CODES = 'delivery_calendar_codes';
    public const string MAX_DAYS_AHEAD = 'max_days_ahead';
    public const string BASE_PRICE = 'base_price';
    public const string VOLUMETRIC_DIVISOR = 'volumetric_divisor';
    public const string SOURCE = 'source';

    /**
     * Get the service code, which is also the shipping method code within the carrier
     *
     * @return string Empty when not set
     */
    public function getCode(): string;

    /**
     * Set the service code
     *
     * @param string $code
     * @return $this
     */
    public function setCode(string $code): static;

    /**
     * Get the internal name of the service, shown to administrators
     *
     * @return string Empty when not set
     */
    public function getName(): string;

    /**
     * Set the internal name of the service
     *
     * @param string $name
     * @return $this
     */
    public function setName(string $name): static;

    /**
     * Get the customer-facing title template
     *
     * The placeholders `{delivery_date}` and `{dispatch_date}` are replaced with the dates of the delivery
     * promise when the service is offered.
     *
     * @return string Empty when not set
     */
    public function getTitle(): string;

    /**
     * Set the customer-facing title template
     *
     * @param string $title May hold the placeholders `{delivery_date}` and `{dispatch_date}`
     * @return $this
     */
    public function setTitle(string $title): static;

    /**
     * Get the buyer-facing heading shared by the services of one delivery speed
     *
     * @return string Empty when the service belongs to no group
     */
    public function getGroupTitle(): string;

    /**
     * Set the buyer-facing heading shared by the services of one delivery speed
     *
     * @param string $groupTitle Empty when the service belongs to no group
     * @return $this
     */
    public function setGroupTitle(string $groupTitle): static;

    /**
     * Get the buyer-facing name of the service without dates, for lists where the dated title does not fit
     *
     * @return string Empty when not set
     */
    public function getShortTitle(): string;

    /**
     * Set the buyer-facing name of the service without dates
     *
     * @param string $shortTitle Empty when not set
     * @return $this
     */
    public function setShortTitle(string $shortTitle): static;

    /**
     * Check whether the service may be offered at all
     *
     * @return bool False when not set
     */
    public function getIsActive(): bool;

    /**
     * Set whether the service may be offered at all
     *
     * @param bool $isActive
     * @return $this
     */
    public function setIsActive(bool $isActive): static;

    /**
     * Get the position of the service among the offers; a lower number comes first
     *
     * @return int Zero when not set
     */
    public function getSortOrder(): int;

    /**
     * Set the position of the service among the offers
     *
     * @param int $sortOrder
     * @return $this
     */
    public function setSortOrder(int $sortOrder): static;

    /**
     * Get the codes of the websites the service is offered on
     *
     * @return string[] Empty when not set
     */
    public function getWebsiteCodes(): array;

    /**
     * Set the codes of the websites the service is offered on
     *
     * @param string[] $websiteCodes
     * @return $this
     */
    public function setWebsiteCodes(array $websiteCodes): static;

    /**
     * Get the codes of the customer groups the service is offered to
     *
     * @return string[] Empty means every customer group
     */
    public function getCustomerGroupCodes(): array;

    /**
     * Set the codes of the customer groups the service is offered to
     *
     * @param string[] $customerGroupCodes Empty means every customer group
     * @return $this
     */
    public function setCustomerGroupCodes(array $customerGroupCodes): static;

    /**
     * Get the codes of the zones the destination must lie in for the service to be offered
     *
     * @return string[] Empty means every destination
     */
    public function getZoneCodes(): array;

    /**
     * Set the codes of the zones the destination must lie in for the service to be offered
     *
     * @param string[] $zoneCodes Empty means every destination
     * @return $this
     */
    public function setZoneCodes(array $zoneCodes): static;

    /**
     * Get the cut-off: the local time on a dispatch day after which an order dispatches on the next dispatch day
     *
     * @return string `HH:MM`, 24-hour, in the store's local time; empty when not set
     */
    public function getCutoffTime(): string;

    /**
     * Set the cut-off time
     *
     * @param string $cutoffTime `HH:MM`, 24-hour, in the store's local time
     * @return $this
     */
    public function setCutoffTime(string $cutoffTime): static;

    /**
     * Get the weekdays orders are dispatched on
     *
     * @return int[] ISO-8601 weekday numbers, 1 = Monday … 7 = Sunday; empty when not set
     */
    public function getDispatchWeekdays(): array;

    /**
     * Set the weekdays orders are dispatched on
     *
     * @param int[] $dispatchWeekdays ISO-8601 weekday numbers, 1 = Monday … 7 = Sunday
     * @return $this
     */
    public function setDispatchWeekdays(array $dispatchWeekdays): static;

    /**
     * Get the weekdays parcels are delivered on
     *
     * @return int[] ISO-8601 weekday numbers, 1 = Monday … 7 = Sunday; empty when not set
     */
    public function getDeliveryWeekdays(): array;

    /**
     * Set the weekdays parcels are delivered on
     *
     * @param int[] $deliveryWeekdays ISO-8601 weekday numbers, 1 = Monday … 7 = Sunday
     * @return $this
     */
    public function setDeliveryWeekdays(array $deliveryWeekdays): static;

    /**
     * Get the number of delivery days counted forward from the dispatch date to reach the delivery date
     *
     * @return int Zero means delivery on the dispatch day; zero when not set
     */
    public function getTransitDays(): int;

    /**
     * Set the number of delivery days between dispatch and delivery
     *
     * @param int $transitDays
     * @return $this
     */
    public function setTransitDays(int $transitDays): static;

    /**
     * Get the codes of the calendars whose dates are not dispatch days
     *
     * @return string[] Empty when not set
     */
    public function getDispatchCalendarCodes(): array;

    /**
     * Set the codes of the calendars whose dates are not dispatch days
     *
     * @param string[] $dispatchCalendarCodes
     * @return $this
     */
    public function setDispatchCalendarCodes(array $dispatchCalendarCodes): static;

    /**
     * Get the codes of the calendars whose dates are not delivery days
     *
     * @return string[] Empty when not set
     */
    public function getDeliveryCalendarCodes(): array;

    /**
     * Set the codes of the calendars whose dates are not delivery days
     *
     * @param string[] $deliveryCalendarCodes
     * @return $this
     */
    public function setDeliveryCalendarCodes(array $deliveryCalendarCodes): static;

    /**
     * Get the most calendar days the delivery date may lie after the order date for the service to be offered
     *
     * @return int|null Null means no limit
     */
    public function getMaxDaysAhead(): ?int;

    /**
     * Set the most calendar days the delivery date may lie after the order date
     *
     * @param int|null $maxDaysAhead Null means no limit
     * @return $this
     */
    public function setMaxDaysAhead(?int $maxDaysAhead): static;

    /**
     * Get the price of the service before rules, in the website's base currency, excluding tax
     *
     * @return float|null Null means the service has a price only when a rule sets one
     */
    public function getBasePrice(): ?float;

    /**
     * Set the price of the service before rules
     *
     * @param float|null $basePrice In the website's base currency, excluding tax; null for no base price
     * @return $this
     */
    public function setBasePrice(?float $basePrice): static;

    /**
     * Get the divisor that turns a parcel's volume in cubic centimetres into its volumetric weight in kilograms
     *
     * @return int|null Null means the carrier's configured default divisor
     */
    public function getVolumetricDivisor(): ?int;

    /**
     * Set the volumetric divisor
     *
     * @param int|null $volumetricDivisor Null means the carrier's configured default divisor
     * @return $this
     */
    public function setVolumetricDivisor(?int $volumetricDivisor): static;

    /**
     * Get who owns the entry: `admin`, or the name of the integration that wrote it
     *
     * The server sets it from the write that stored the entry; a value sent on input is ignored.
     *
     * @return string|null Null on an entry that has not been stored
     */
    public function getSource(): ?string;

    /**
     * Set who owns the entry
     *
     * @param string|null $source
     * @return $this
     */
    public function setSource(?string $source): static;
}
