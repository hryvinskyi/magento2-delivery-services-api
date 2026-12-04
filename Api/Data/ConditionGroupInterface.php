<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DeliveryServicesApi\Api\Data;

/**
 * A group of conditions of a delivery rule, joined by its aggregator
 *
 * With the aggregator `all` the group holds when every one of its conditions and child groups holds; with `any`, when
 * at least one does. A group holds at least one condition or child group, and a rule nests groups at most
 * {@see RuleInterface::MAX_GROUP_LEVELS} levels deep, the rule's own conditions counting as the first level; the
 * catalogue writer refuses anything else. Conditions and child groups keep their order, which carries no meaning for
 * evaluation.
 *
 * @api
 */
interface ConditionGroupInterface
{
    public const string AGGREGATOR = 'aggregator';
    public const string CONDITIONS = 'conditions';
    public const string CONDITION_GROUPS = 'condition_groups';

    /**
     * Every member of the group must hold
     */
    public const string AGGREGATOR_ALL = 'all';

    /**
     * At least one member of the group must hold
     */
    public const string AGGREGATOR_ANY = 'any';

    /**
     * Get how the members of the group are joined: `all` or `any`
     *
     * @return string Empty when not set
     */
    public function getAggregator(): string;

    /**
     * Set how the members of the group are joined
     *
     * @param string $aggregator `all` or `any`
     * @return $this
     */
    public function setAggregator(string $aggregator): static;

    /**
     * Get the conditions of the group
     *
     * @return \Hryvinskyi\DeliveryServicesApi\Api\Data\ConditionInterface[]
     */
    public function getConditions(): array;

    /**
     * Set the conditions of the group
     *
     * @param \Hryvinskyi\DeliveryServicesApi\Api\Data\ConditionInterface[] $conditions Kept in the given order
     * @return $this
     */
    public function setConditions(array $conditions): static;

    /**
     * Get the child groups of the group
     *
     * @return \Hryvinskyi\DeliveryServicesApi\Api\Data\ConditionGroupInterface[]
     */
    public function getConditionGroups(): array;

    /**
     * Set the child groups of the group
     *
     * @param \Hryvinskyi\DeliveryServicesApi\Api\Data\ConditionGroupInterface[] $conditionGroups In the given order
     * @return $this
     */
    public function setConditionGroups(array $conditionGroups): static;
}
