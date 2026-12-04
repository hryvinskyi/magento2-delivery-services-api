<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DeliveryServicesApi\Api;

use Hryvinskyi\DeliveryServicesApi\Api\Data\CatalogueInterface;

/**
 * Reads the catalogue as one document, and its revision
 *
 * @api
 */
interface CatalogueExportInterface
{
    /**
     * Get the catalogue's entries as one document
     *
     * @param string|null $source Only the entries this source owns; null for every entry
     * @return \Hryvinskyi\DeliveryServicesApi\Api\Data\CatalogueInterface
     */
    public function export(?string $source = null): CatalogueInterface;

    /**
     * Get the catalogue revision: a number that grows by one on every write that changed something
     *
     * @return int
     */
    public function getRevision(): int;
}
