<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DeliveryServicesApi\Api\Exception;

use Magento\Framework\Exception\LocalizedException;

/**
 * A catalogue entry, or a part of one, that cannot be understood
 *
 * Its message is a translated sentence naming the problem, written to be shown to whoever wrote the entry.
 *
 * @api
 */
class InvalidCatalogueEntryException extends LocalizedException
{
}
