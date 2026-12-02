<?php

declare(strict_types=1);

namespace Aoc2026;

/**
 * Small helpers for the usual input shapes. Add more as the days need them.
 */
final class Input
{
    /** The whole input as one string, without surrounding whitespace or the trailing newline */
    public static function string(string $input): string
    {
        return trim(str_replace("\r\n", "\n", $input));
    }

    /** @return list<string> non-empty lines, without the trailing newline */
    public static function lines(string $input): array
    {
        return array_values(array_filter(
            explode("\n", rtrim(str_replace("\r\n", "\n", $input))),
            static fn(string $line): bool => $line !== '',
        ));
    }

    /** @return list<string> blocks separated by a blank line */
    public static function blocks(string $input): array
    {
        return explode("\n\n", trim(str_replace("\r\n", "\n", $input)));
    }

    /** @return list<int> every integer in the text, negative ones included */
    public static function ints(string $text): array
    {
        preg_match_all('/-?\d+/', $text, $matches);

        return array_map(intval(...), $matches[0]);
    }

    /** @return list<list<string>> the input as a grid of characters, [row][column] */
    public static function grid(string $input): array
    {
        return array_map(str_split(...), self::lines($input));
    }
}
