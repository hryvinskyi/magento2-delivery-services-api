<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DeliveryServicesApi\Api\Data;

/**
 * A zone of the catalogue: a named set of destination patterns, the only owner of geography
 *
 * A destination lies in the zone when it matches any of the zone's patterns.
 *
 * @api
 */
interface ZoneInterface
{
    public const string CODE = 'code';
    public const string NAME = 'name';
    public const string PATTERNS = 'patterns';
    public const string SOURCE = 'source';

    /**
     * Get the zone code
     *
     * @return string Empty when not set
     */
    public function getCode(): string;

    /**
     * Set the zone code
     *
     * @param string $code
     * @return $this
     */
    public function setCode(string $code): static;

    /**
     * Get the internal name of the zone, shown to administrators
     *
     * @return string Empty when not set
     */
    public function getName(): string;

    /**
     * Set the internal name of the zone
     *
     * @param string $name
     * @return $this
     */
    public function setName(string $name): static;

    /**
     * Get the destination patterns of the zone
     *
     * @return \Hryvinskyi\DeliveryServicesApi\Api\Data\ZonePatternInterface[] Empty when not set
     */
    public function getPatterns(): array;

    /**
     * Set the destination patterns of the zone
     *
     * @param \Hryvinskyi\DeliveryServicesApi\Api\Data\ZonePatternInterface[] $patterns
     * @return $this
     */
    public function setPatterns(array $patterns): static;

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
