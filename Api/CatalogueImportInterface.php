<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DeliveryServicesApi\Api;

use Hryvinskyi\DeliveryServicesApi\Api\Data\CatalogueInterface;
use Hryvinskyi\DeliveryServicesApi\Api\Data\ImportResultInterface;

/**
 * Writes a catalogue document: its services, rules, zones and calendars, all or nothing
 *
 * The whole document is validated before anything is written, and every error is reported together. Entries are
 * matched by code. Writing the same document twice changes nothing: unchanged entries are reported as such and
 * the revision does not move. An entry whose content is unchanged but which another source owned is reported as
 * updated, and its ownership moves to the writing source.
 *
 * Over the web API the source is always the calling token's own (an integration's normalised name), whatever the
 * request names, and a write that would update an entry another source owns, `admin` included, is refused with
 * HTTP 403 unless the token may manage every source. Web API imports are refused on the asynchronous and bulk
 * paths. In-process callers are not limited by ownership.
 *
 * @api
 */
interface CatalogueImportInterface
{
    /**
     * Mode that upserts the document's entries and leaves every other entry alone
     */
    public const string MODE_MERGE = 'merge';

    /**
     * Mode that also deletes the entries of the same source the document does not mention
     *
     * Entries of other sources are never touched.
     */
    public const string MODE_REPLACE = 'replace';

    /**
     * Write a catalogue document
     *
     * @param \Hryvinskyi\DeliveryServicesApi\Api\Data\CatalogueInterface $catalogue The entries to write
     * @param string $source Who owns the written entries, and the scope of a replace. `admin` is reserved for
     *     entries edited one at a time through the management contracts and is refused here
     * @param string $mode `merge` or `replace`
     * @param bool $dryRun Validate and report what would change, storing nothing
     * @param int|null $expectedRevision The revision the caller read; a write that would change something fails
     *     when the current revision differs from it. A write that would change nothing succeeds whatever it says, so a
     *     retried request whose first attempt was stored is not a conflict
     * @return \Hryvinskyi\DeliveryServicesApi\Api\Data\ImportResultInterface
     * @throws \Magento\Framework\Exception\InputException Carrying every validation error of the document
     * @throws \Magento\Framework\Exception\StateException When the write would change something and the current
     *     revision is not the expected one
     * @throws \Magento\Framework\Webapi\Exception Over the web API only, with HTTP 403, when the write would update an
     *     entry another source owns and the caller may not manage every source
     */
    public function import(
        CatalogueInterface $catalogue,
        string $source = 'api',
        string $mode = self::MODE_MERGE,
        bool $dryRun = false,
        ?int $expectedRevision = null
    ): ImportResultInterface;
}
