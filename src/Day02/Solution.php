<?php

declare(strict_types=1);

namespace Aoc2026\Day02;

use Aoc2026\Input;
use Aoc2026\Puzzle;

/**
 * https://adventofcode.com/2026/day/2
 */
final class Solution implements Puzzle
{
    public function part1(string $input): int|string
    {
        $str = Input::string($input);
        $previous = "r"; // the robot starts at a red waypoint

        $numbers = ["r" => 0, "o" => 1, "y" => 2, "g" => 3, "b" => 4, "v" => 5];
        $result = 0;
        foreach (str_split($str) as $char) {
            if ($numbers[$char] > $numbers[$previous]) {
                $result+=$numbers[$char] - $numbers[$previous];
            }
            else {
                $result+=$numbers[$char] + (6 - $numbers[$previous]);
            }
            $previous = $char;
        }
        return $result;
    }

    public function part2(string $input): int|string
    {
        $counts = count_chars(Input::string($input), 1); // [byte value => count]
        $rearranged = '';
        foreach (['r', 'v', 'b', 'g', 'y', 'o'] as $color) {
            $rearranged .= str_repeat($color, $counts[ord($color)] ?? 0);
        }
        return $this->part1($rearranged);
    }
}
