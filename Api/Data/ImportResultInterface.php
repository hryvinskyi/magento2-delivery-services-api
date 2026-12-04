<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DeliveryServicesApi\Api\Data;

/**
 * The outcome of a catalogue write: the revision after it, whether it changed anything, and what happened to
 * each entry
 *
 * @api
 */
interface ImportResultInterface
{
    public const string REVISION = 'revision';
    public const string CHANGED = 'changed';
    public const string IS_DRY_RUN = 'is_dry_run';
    public const string ITEMS = 'items';

    /**
     * Get the catalogue revision after the write
     *
     * The revision grows by one on every write that changed something; a write that changed nothing, and a dry
     * run, report the current revision.
     *
     * @return int
     */
    public function getRevision(): int;

    /**
     * Set the catalogue revision after the write
     *
     * @param int $revision
     * @return $this
     */
    public function setRevision(int $revision): static;

    /**
     * Check whether the write changed anything, or on a dry run whether it would have
     *
     * @return bool
     */
    public function getChanged(): bool;

    /**
     * Set whether the write changed anything
     *
     * @param bool $changed
     * @return $this
     */
    public function setChanged(bool $changed): static;

    /**
     * Check whether the write was a dry run, which validated and planned but stored nothing
     *
     * @return bool
     */
    public function getIsDryRun(): bool;

    /**
     * Set whether the write was a dry run
     *
     * @param bool $isDryRun
     * @return $this
     */
    public function setIsDryRun(bool $isDryRun): static;

    /**
     * Get what happened to each entry the write touched
     *
     * @return \Hryvinskyi\DeliveryServicesApi\Api\Data\ImportItemResultInterface[]
     */
    public function getItems(): array;

    /**
     * Set what happened to each entry the write touched
     *
     * @param \Hryvinskyi\DeliveryServicesApi\Api\Data\ImportItemResultInterface[] $items
     * @return $this
     */
    public function setItems(array $items): static;
}
