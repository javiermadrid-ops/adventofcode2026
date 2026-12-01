<?php

declare(strict_types=1);

namespace Aoc2026\Day01;

use Aoc2026\Input;
use Aoc2026\Puzzle;

/**
 * https://adventofcode.com/2026/day/1
 */
final class Solution implements Puzzle
{
    /** The product of the three most frequent numbers. */
    public function part1(string $input): int|string
    {
        $counts = [];
        foreach (Input::ints($input) as $number) {
            $counts[$number] = ($counts[$number] ?? 0) + 1;
        }

        arsort($counts);

        return array_product(array_slice(array_keys($counts), 0, 3));
    }

    public function part2(string $input): int|string
    {
        $counts = [];
        foreach (Input::ints($input) as $number) {
            $counts[$number] = ($counts[$number] ?? 0) + 1;
        }

        asort($counts);

        return array_product(array_slice(array_keys($counts), 0, 3));
    }
}
