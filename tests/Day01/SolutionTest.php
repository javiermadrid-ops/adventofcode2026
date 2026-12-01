<?php

declare(strict_types=1);

namespace Aoc2026\Tests\Day01;

use Aoc2026\Day01\Solution;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class SolutionTest extends TestCase
{
    // Hand-made example, every number with a different frequency so there are no ties:
    // 7 ×5, 3 ×4, 2 ×3, 10 ×2, 6 ×1
    private const string EXAMPLE = <<<'TXT'
        7
        3
        7
        2
        10
        3
        7
        6
        2
        3
        7
        10
        2
        3
        7
        TXT;

    #[Test]
    public function part1MultipliesTheThreeMostFrequentNumbers(): void
    {
        self::assertSame(7 * 3 * 2, new Solution()->part1(self::EXAMPLE));
    }

    #[Test]
    public function part2MultipliesTheThreeLeastFrequentNumbers(): void
    {
        self::assertSame(6 * 10 * 2, new Solution()->part2(self::EXAMPLE));
    }
}
