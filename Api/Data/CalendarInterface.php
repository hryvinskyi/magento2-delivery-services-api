<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DeliveryServicesApi\Api\Data;

/**
 * A calendar of the catalogue: a named set of non-working dates
 *
 * Bank holidays, a warehouse shutdown or a courier's closures; a service names the calendars whose dates are not
 * dispatch days and those whose dates are not delivery days.
 *
 * @api
 */
interface CalendarInterface
{
    public const string CODE = 'code';
    public const string NAME = 'name';
    public const string DATES = 'dates';
    public const string SOURCE = 'source';

    /**
     * Get the calendar code
     *
     * @return string Empty when not set
     */
    public function getCode(): string;

    /**
     * Set the calendar code
     *
     * @param string $code
     * @return $this
     */
    public function setCode(string $code): static;

    /**
     * Get the internal name of the calendar, shown to administrators
     *
     * @return string Empty when not set
     */
    public function getName(): string;

    /**
     * Set the internal name of the calendar
     *
     * @param string $name
     * @return $this
     */
    public function setName(string $name): static;

    /**
     * Get the non-working dates of the calendar
     *
     * @return \Hryvinskyi\DeliveryServicesApi\Api\Data\CalendarDateInterface[] Empty when not set
     */
    public function getDates(): array;

    /**
     * Set the non-working dates of the calendar
     *
     * @param \Hryvinskyi\DeliveryServicesApi\Api\Data\CalendarDateInterface[] $dates
     * @return $this
     */
    public function setDates(array $dates): static;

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
