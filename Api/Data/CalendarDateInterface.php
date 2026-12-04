<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DeliveryServicesApi\Api\Data;

/**
 * One non-working date of a calendar
 *
 * @api
 */
interface CalendarDateInterface
{
    public const string DATE = 'date';
    public const string LABEL = 'label';

    /**
     * Get the date
     *
     * @return string `Y-m-d`; empty when not set
     */
    public function getDate(): string;

    /**
     * Set the date
     *
     * @param string $date `Y-m-d`
     * @return $this
     */
    public function setDate(string $date): static;

    /**
     * Get what the date is, for people reading the calendar
     *
     * @return string|null Null when the date carries no label
     */
    public function getLabel(): ?string;

    /**
     * Set what the date is
     *
     * @param string|null $label
     * @return $this
     */
    public function setLabel(?string $label): static;
}
