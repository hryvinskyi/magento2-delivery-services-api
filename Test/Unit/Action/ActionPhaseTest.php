<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\DeliveryServicesApi\Test\Unit\Action;

use Hryvinskyi\DeliveryServicesApi\Api\Action\ActionPhase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * The action phases are stored and exchanged by their string values, so each value must lead back to its phase
 */
class ActionPhaseTest extends TestCase
{
    /**
     * Every phase is found again from its stored value
     *
     * @dataProvider phases
     * @param ActionPhase $phase
     * @return void
     */
    #[DataProvider('phases')]
    public function testEveryPhaseRoundTripsThroughItsValue(ActionPhase $phase): void
    {
        self::assertSame($phase, ActionPhase::from($phase->value));
    }

    /**
     * Every action phase, keyed by its value
     *
     * @return array<string, array{ActionPhase}>
     */
    public static function phases(): array
    {
        $phases = [];
        foreach (ActionPhase::cases() as $phase) {
            $phases[$phase->value] = [$phase];
        }

        return $phases;
    }
}
