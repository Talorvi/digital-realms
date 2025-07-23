<?php

namespace Tests\Unit;

use App\Models\UserDigimon;
use PHPUnit\Framework\TestCase;

class UserDigimonLevelTest extends TestCase
{
    /**
     * @dataProvider expLevelProvider
     */
    public function test_get_level_returns_expected_level(int $exp, int $expectedLevel): void
    {
        $digimon = new UserDigimon();
        $digimon->exp = $exp;

        $this->assertSame($expectedLevel, $digimon->getLevel());
    }

    public static function expLevelProvider(): array
    {
        return [
            'level 1 upper bound' => [0, 1],
            'level 2 threshold' => [50, 2],
            'level 3 threshold' => [150, 3],
            'level 4 threshold' => [500, 4],
        ];
    }
}

