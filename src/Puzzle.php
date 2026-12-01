<?php

declare(strict_types=1);

namespace Aoc2026;

/**
 * One day of Advent of Code. Both parts receive the raw input, exactly as downloaded.
 */
interface Puzzle
{
    public function part1(string $input): int|string;

    public function part2(string $input): int|string;
}
