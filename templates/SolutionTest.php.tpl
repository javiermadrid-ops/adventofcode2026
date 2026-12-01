<?php

declare(strict_types=1);

namespace Aoc2026\Tests\Day{{DD}};

use Aoc2026\Day{{DD}}\Solution;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class SolutionTest extends TestCase
{
    // Paste the example from the puzzle text here.
    private const string EXAMPLE = <<<'TXT'
        TXT;

    #[Test]
    public function part1SolvesTheExample(): void
    {
        if (self::EXAMPLE === '') {
            self::markTestIncomplete('Paste the example of day {{D}} into EXAMPLE');
        }

        self::assertSame(0, new Solution()->part1(self::EXAMPLE));
    }

    #[Test]
    public function part2SolvesTheExample(): void
    {
        self::markTestIncomplete('Unlock part 2 of day {{D}} first');

        self::assertSame(0, new Solution()->part2(self::EXAMPLE));
    }
}
