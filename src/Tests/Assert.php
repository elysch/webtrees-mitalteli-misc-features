<?php

declare(strict_types=1);

namespace MitalteliMiscFeatures\Tests;

/**
 * The assertions of the tests.
 */
final class Assert
{
    /**
     * @param mixed $expected
     * @param mixed $actual
     */
    public static function same($expected, $actual, string $what = ''): void
    {
        if ($expected !== $actual) {
            throw new TestFailure(($what === '' ? '' : $what . ': ') . 'expected ' . self::show($expected) . ', got ' . self::show($actual));
        }
    }

    public static function true(bool $condition, string $what = ''): void
    {
        if (!$condition) {
            throw new TestFailure($what === '' ? 'expected true' : $what);
        }
    }

    public static function false(bool $condition, string $what = ''): void
    {
        self::true(!$condition, $what === '' ? 'expected false' : $what);
    }

    public static function contains(string $needle, string $haystack, string $what = ''): void
    {
        if (strpos($haystack, $needle) === false) {
            throw new TestFailure(($what === '' ? '' : $what . ': ') . 'expected ' . self::show($haystack) . ' to contain ' . self::show($needle));
        }
    }

    public static function notContains(string $needle, string $haystack, string $what = ''): void
    {
        if (strpos($haystack, $needle) !== false) {
            throw new TestFailure(($what === '' ? '' : $what . ': ') . 'expected ' . self::show($haystack) . ' not to contain ' . self::show($needle));
        }
    }

    /**
     * Compares a table of cases: [label => [expected, actual]] and reports every case that fails.
     *
     * @param array<string,array{0:mixed,1:mixed}> $cases
     */
    public static function cases(array $cases): void
    {
        $failures = [];

        foreach ($cases as $label => [$expected, $actual]) {
            if ($expected !== $actual) {
                $failures[] = $label . ' → expected ' . self::show($expected) . ', got ' . self::show($actual);
            }
        }

        if ($failures !== []) {
            throw new TestFailure(count($failures) . ' of ' . count($cases) . ' cases fail: ' . implode(' | ', $failures));
        }
    }

    public static function skip(string $reason): void
    {
        throw new TestSkipped($reason);
    }

    /**
     * @param mixed $value
     */
    private static function show($value): string
    {
        $json = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PARTIAL_OUTPUT_ON_ERROR);
        $json = $json === false ? gettype($value) : $json;

        return mb_strlen($json) > 160 ? mb_substr($json, 0, 160) . '…' : $json;
    }
}
