<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DeliveryServicesApi\Api\Data;

/**
 * The delivery catalogue as one document: its services, rules, zones and calendars
 *
 * @api
 */
interface CatalogueInterface
{
    public const string SERVICES = 'services';
    public const string RULES = 'rules';
    public const string ZONES = 'zones';
    public const string CALENDARS = 'calendars';

    /**
     * Get the delivery services
     *
     * @return \Hryvinskyi\DeliveryServicesApi\Api\Data\ServiceInterface[] Empty when not set
     */
    public function getServices(): array;

    /**
     * Set the delivery services
     *
     * @param \Hryvinskyi\DeliveryServicesApi\Api\Data\ServiceInterface[] $services
     * @return $this
     */
    public function setServices(array $services): static;

    /**
     * Get the delivery rules
     *
     * @return \Hryvinskyi\DeliveryServicesApi\Api\Data\RuleInterface[] Empty when not set
     */
    public function getRules(): array;

    /**
     * Set the delivery rules
     *
     * @param \Hryvinskyi\DeliveryServicesApi\Api\Data\RuleInterface[] $rules
     * @return $this
     */
    public function setRules(array $rules): static;

    /**
     * Get the zones
     *
     * @return \Hryvinskyi\DeliveryServicesApi\Api\Data\ZoneInterface[] Empty when not set
     */
    public function getZones(): array;

    /**
     * Set the zones
     *
     * @param \Hryvinskyi\DeliveryServicesApi\Api\Data\ZoneInterface[] $zones
     * @return $this
     */
    public function setZones(array $zones): static;

    /**
     * Get the calendars
     *
     * @return \Hryvinskyi\DeliveryServicesApi\Api\Data\CalendarInterface[] Empty when not set
     */
    public function getCalendars(): array;

    /**
     * Set the calendars
     *
     * @param \Hryvinskyi\DeliveryServicesApi\Api\Data\CalendarInterface[] $calendars
     * @return $this
     */
    public function setCalendars(array $calendars): static;
}
