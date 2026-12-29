<?php

/**
 * mitalteli-misc-features
 * Copyright (C) 2025
 */

declare(strict_types=1);

namespace MitalteliMiscFeatures\Services;

use MitalteliMiscFeatures\Elements\MarriageType;

/**
 * The types of union that the administrator adds to the ones of MarriageType (module setting "marriage_types").
 *
 * The setting is text, one type per line:
 *
 *   Domestic partnership            the GEDCOM value is the name in capitals: DOMESTIC PARTNERSHIP
 *   SEPARATED = Separated couple    "VALUE = name": VALUE is what is saved in MARR:TYPE, the name what is shown
 */
final class MarriageTypes
{
    /** The longest value (and name) that is accepted. */
    public const MAX_LENGTH = 90;

    /** The most types that are accepted. */
    public const MAX_TYPES = 50;

    /**
     * @return array<string,string> GEDCOM value => name
     */
    public static function parse(string $text): array
    {
        $builtin = [
            MarriageType::VALUE_CIVIL        => true,
            MarriageType::VALUE_COMMON_LAW   => true,
            MarriageType::VALUE_COHABITATION => true,
            MarriageType::VALUE_PARTNERS     => true,
            MarriageType::VALUE_RELIGIOUS    => true,
            'RELI'                           => true, // canonicalised to RELIGIOUS
        ];

        $types = [];

        foreach ((array) preg_split('/\R/u', $text) as $line) {
            $line = self::clean((string) $line);

            if ($line === '') {
                continue;
            }

            if (strpos($line, '=') !== false) {
                [$value, $name] = array_map('trim', explode('=', $line, 2));
                $name           = $name === '' ? $value : $name;
            } else {
                $value = $line;
                $name  = $line;
            }

            $value = mb_strtoupper($value);

            // The value is a GEDCOM line value: no "@" (a pointer), not empty, not too long.
            if ($value === '' || strpos($value, '@') !== false || mb_strlen($value) > self::MAX_LENGTH) {
                continue;
            }

            if (isset($builtin[$value]) || isset($types[$value])) {
                continue;
            }

            $types[$value] = mb_substr($name, 0, self::MAX_LENGTH);

            if (count($types) >= self::MAX_TYPES) {
                break;
            }
        }

        return $types;
    }

    /**
     * What is saved: no control characters and no characters outside the Basic Multilingual Plane (a database
     * that does not use 4-byte UTF-8 rejects them: SQLSTATE 22007).
     */
    public static function clean(string $text): string
    {
        $text = (string) preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $text);
        $text = (string) preg_replace('/[\x{10000}-\x{10FFFF}]/u', '', $text);

        return trim((string) preg_replace('/\s+/u', ' ', $text));
    }

    /**
     * The text of the setting as it is saved: one clean line per type.
     */
    public static function normaliseSetting(string $text): string
    {
        $lines = [];

        foreach ((array) preg_split('/\R/u', $text) as $line) {
            $line = self::clean((string) $line);

            if ($line !== '') {
                $lines[] = $line;
            }
        }

        return implode("\n", $lines);
    }
}
