<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DeliveryServicesApi\Api\Data;

/**
 * A delivery rule of the catalogue: a conditional change to the price or availability of delivery services
 *
 * The rule applies when its conditions hold: they form the rule's root condition group — its own conditions and
 * child groups, joined by its condition aggregator (`all` unless set). A rule that sets neither aggregator nor groups
 * applies when every one of its conditions holds, as rules always have. Rules are evaluated by ascending priority,
 * ties broken by code. A REST caller may leave any field out: a getter answers with the empty value of its type,
 * `all` for the condition aggregator, or `null` for the action, and the catalogue writer reports every required field
 * that is missing, the action included.
 *
 * @api
 */
interface RuleInterface
{
    public const string CODE = 'code';
    public const string NAME = 'name';
    public const string IS_ACTIVE = 'is_active';
    public const string PRIORITY = 'priority';
    public const string STOP_PROCESSING = 'stop_processing';
    public const string SERVICE_CODES = 'service_codes';
    public const string CONDITIONS = 'conditions';
    public const string CONDITION_AGGREGATOR = 'condition_aggregator';
    public const string CONDITION_GROUPS = 'condition_groups';
    public const string ACTION = 'action';
    public const string SOURCE = 'source';

    /**
     * How many levels of condition groups a rule may hold, its own conditions counting as the first
     */
    public const int MAX_GROUP_LEVELS = 5;

    /**
     * Get the rule code
     *
     * @return string Empty when not set
     */
    public function getCode(): string;

    /**
     * Set the rule code
     *
     * @param string $code
     * @return $this
     */
    public function setCode(string $code): static;

    /**
     * Get the internal name of the rule, shown to administrators
     *
     * @return string Empty when not set
     */
    public function getName(): string;

    /**
     * Set the internal name of the rule
     *
     * @param string $name
     * @return $this
     */
    public function setName(string $name): static;

    /**
     * Check whether the rule takes part in evaluation
     *
     * @return bool False when not set
     */
    public function getIsActive(): bool;

    /**
     * Set whether the rule takes part in evaluation
     *
     * @param bool $isActive
     * @return $this
     */
    public function setIsActive(bool $isActive): static;

    /**
     * Get the priority; a lower number is evaluated first
     *
     * @return int Zero when not set
     */
    public function getPriority(): int;

    /**
     * Set the priority
     *
     * @param int $priority A lower number is evaluated first
     * @return $this
     */
    public function setPriority(int $priority): static;

    /**
     * Check whether a match of this rule ends the price adjustments of the service it matched for
     *
     * @return bool False when not set
     */
    public function getStopProcessing(): bool;

    /**
     * Set whether a match of this rule ends the price adjustments of the service it matched for
     *
     * @param bool $stopProcessing
     * @return $this
     */
    public function setStopProcessing(bool $stopProcessing): static;

    /**
     * Get the codes of the services the rule applies to
     *
     * Empty means every service of the rule's own source, never a service another source owns: the catalogue
     * serves several websites fed by different owners, and one owner's catch-all rule must not re-price another
     * owner's services.
     *
     * @return string[]
     */
    public function getServiceCodes(): array;

    /**
     * Set the codes of the services the rule applies to
     *
     * @param string[] $serviceCodes Empty means every service of the rule's own source
     * @return $this
     */
    public function setServiceCodes(array $serviceCodes): static;

    /**
     * Get the conditions of the rule's root group; with no condition groups either, none means the rule always matches
     *
     * @return \Hryvinskyi\DeliveryServicesApi\Api\Data\ConditionInterface[]
     */
    public function getConditions(): array;

    /**
     * Set the conditions of the rule's root group
     *
     * @param \Hryvinskyi\DeliveryServicesApi\Api\Data\ConditionInterface[] $conditions Kept in the given order
     * @return $this
     */
    public function setConditions(array $conditions): static;

    /**
     * Get how the rule's root group joins its conditions and child groups: `all` or `any`
     *
     * @return string `all` when not set
     */
    public function getConditionAggregator(): string;

    /**
     * Set how the rule's root group joins its conditions and child groups
     *
     * @param string $conditionAggregator `all` or `any`
     * @return $this
     */
    public function setConditionAggregator(string $conditionAggregator): static;

    /**
     * Get the child groups of the rule's root group
     *
     * @return \Hryvinskyi\DeliveryServicesApi\Api\Data\ConditionGroupInterface[]
     */
    public function getConditionGroups(): array;

    /**
     * Set the child groups of the rule's root group
     *
     * @param \Hryvinskyi\DeliveryServicesApi\Api\Data\ConditionGroupInterface[] $conditionGroups In the given order
     * @return $this
     */
    public function setConditionGroups(array $conditionGroups): static;

    /**
     * Get what the rule does when it matches
     *
     * Every stored rule has an action; it is null only on input that left it out, which the catalogue writer
     * refuses with a validation error.
     *
     * @return \Hryvinskyi\DeliveryServicesApi\Api\Data\ActionInterface|null
     */
    public function getAction(): ?ActionInterface;

    /**
     * Set what the rule does when it matches
     *
     * @param \Hryvinskyi\DeliveryServicesApi\Api\Data\ActionInterface|null $action
     * @return $this
     */
    public function setAction(?ActionInterface $action): static;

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
