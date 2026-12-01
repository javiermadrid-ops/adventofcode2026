<?php

declare(strict_types=1);

namespace Aoc2026\Tests\Day01;

use Aoc2026\Day01\Solution;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class SolutionTest extends TestCase
{
    // Example from the puzzle text. Frequencies: 57 ×6, 43 ×5, 76 ×4, 78 ×3, 45 ×2, 55 ×1
    private const string EXAMPLE = <<<'TXT'
        57
        57
        55
        57
        76
        78
        57
        45
        43
        78
        43
        76
        43
        78
        57
        45
        57
        76
        43
        43
        76
        TXT;

    #[Test]
    public function part1MultipliesTheThreeMostFrequentNumbers(): void
    {
        self::assertSame(57 * 43 * 76, new Solution()->part1(self::EXAMPLE));
    }

    #[Test]
    public function part2MultipliesTheThreeLeastFrequentNumbers(): void
    {
        self::assertSame(55 * 45 * 78, new Solution()->part2(self::EXAMPLE));
    }
}
