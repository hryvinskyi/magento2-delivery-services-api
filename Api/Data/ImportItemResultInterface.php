<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DeliveryServicesApi\Api\Data;

/**
 * What a catalogue write did to one entry, named by its entity type and code
 *
 * @api
 */
interface ImportItemResultInterface
{
    public const string ENTITY = 'entity';
    public const string CODE = 'code';
    public const string STATUS = 'status';

    /**
     * Entity type of a delivery service
     */
    public const string ENTITY_SERVICE = 'service';

    /**
     * Entity type of a delivery rule
     */
    public const string ENTITY_RULE = 'rule';

    /**
     * Entity type of a zone
     */
    public const string ENTITY_ZONE = 'zone';

    /**
     * Entity type of a calendar
     */
    public const string ENTITY_CALENDAR = 'calendar';

    /**
     * The entry did not exist and was stored
     */
    public const string STATUS_CREATED = 'created';

    /**
     * The entry existed and its content or its owner changed
     */
    public const string STATUS_UPDATED = 'updated';

    /**
     * The entry existed with the same content and the same owner
     */
    public const string STATUS_UNCHANGED = 'unchanged';

    /**
     * The entry was removed
     */
    public const string STATUS_DELETED = 'deleted';

    /**
     * Get the entity type of the entry
     *
     * @return string One of `service`, `rule`, `zone`, `calendar`
     */
    public function getEntity(): string;

    /**
     * Set the entity type of the entry
     *
     * @param string $entity One of `service`, `rule`, `zone`, `calendar`
     * @return $this
     */
    public function setEntity(string $entity): static;

    /**
     * Get the code of the entry
     *
     * @return string
     */
    public function getCode(): string;

    /**
     * Set the code of the entry
     *
     * @param string $code
     * @return $this
     */
    public function setCode(string $code): static;

    /**
     * Get what happened to the entry, or on a dry run what would have happened
     *
     * @return string One of `created`, `updated`, `unchanged`, `deleted`
     */
    public function getStatus(): string;

    /**
     * Set what happened to the entry
     *
     * @param string $status One of `created`, `updated`, `unchanged`, `deleted`
     * @return $this
     */
    public function setStatus(string $status): static;
}
