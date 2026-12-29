<?php

declare(strict_types=1);

namespace MitalteliMiscFeatures\Tests;

use MitalteliMiscFeatures\Elements\MarriageType;
use MitalteliMiscFeatures\Services\MarriageTypes;
use MitalteliMiscFeatures\WebtreesCompat;

/**
 * Tests of the types of union (MARR:TYPE) that the administrator can add.
 */
final class MarriageTypeTests
{
    /**
     * @return array<string,array{0:string,1:callable}>
     */
    public static function tests(): array
    {
        return [
            'marriage.parse.basic' => ['One type per line: the name, or VALUE = name', static function (): void {
                Assert::same(
                    ['DOMESTIC PARTNERSHIP' => 'Domestic partnership', 'SEPARATED' => 'Separated couple', 'ÑU' => 'ñu'],
                    MarriageTypes::parse("Domestic partnership\nSeparated = Separated couple\n  ñu  "),
                );
            }],

            'marriage.parse.empty' => ['Blank lines and empty text give nothing', static function (): void {
                Assert::cases([
                    'empty'       => [[], MarriageTypes::parse('')],
                    'blank lines' => [[], MarriageTypes::parse("\n  \n\t\n")],
                    'only equals signs' => [[], MarriageTypes::parse("=\n = \n=x")],
                ]);
            }],

            'marriage.parse.builtin' => ['The types of the module are not added twice (also RELI)', static function (): void {
                Assert::same([], MarriageTypes::parse("civil\nCommon law\ncohabitation\npartners\nReligious\nreli"));
            }],

            'marriage.parse.duplicates' => ['A repeated type counts once (the first one wins)', static function (): void {
                Assert::same(['X' => 'First'], MarriageTypes::parse("x = First\nX = Second\n x"));
            }],

            'marriage.parse.invalid' => ['A "@" in the value, control characters and emoji', static function (): void {
                Assert::cases([
                    'pointer'        => [[], MarriageTypes::parse('@I1@')],
                    'at sign'        => [[], MarriageTypes::parse('a@b = Name')],
                    'control chars'  => [['A B' => 'a b'], MarriageTypes::parse("a\x00b")],
                    'emoji removed'  => [['AB' => 'ab'], MarriageTypes::parse("a\u{1F600}b")],
                    'no name'        => [['X' => 'x'], MarriageTypes::parse('x =')],
                ]);
            }],

            'marriage.parse.limits' => ['Very long values and too many types', static function (): void {
                Assert::same([], MarriageTypes::parse(str_repeat('a', MarriageTypes::MAX_LENGTH + 1)), 'value too long');

                $name = MarriageTypes::parse('X = ' . str_repeat('n', 500));
                Assert::same(MarriageTypes::MAX_LENGTH, mb_strlen($name['X'] ?? ''), 'name is cut');

                $lines = [];
                for ($i = 0; $i < MarriageTypes::MAX_TYPES + 20; $i++) {
                    $lines[] = 'type ' . $i;
                }

                Assert::same(MarriageTypes::MAX_TYPES, count(MarriageTypes::parse(implode("\n", $lines))), 'number of types');
            }],

            'marriage.parse.numbers' => ['A value that is a number is kept as text', static function (): void {
                $values = (new MarriageType('Marriage type', MarriageTypes::parse('1900')))->values();

                Assert::true(array_key_exists('1900', $values), 'the value 1900 is in the list');
                Assert::same('1900', (string) array_search('1900', $values, true), 'with its name');
            }],

            'marriage.setting.save' => ['The text of the setting is saved clean, one line per type', static function (): void {
                Assert::cases([
                    'tidy'   => ["a\nb = B", MarriageTypes::normaliseSetting("  a \r\n\r\n b  =  B \n")],
                    'empty'  => ['', MarriageTypes::normaliseSetting("\n \n")],
                    'emoji'  => ['ab', MarriageTypes::normaliseSetting("a\u{1F600}b")],
                ]);
            }],

            'marriage.element.values' => ['The list of values of the element: the standard ones, Cohabitation and the added ones', static function (): void {
                $values = (new MarriageType('Marriage type', ['SEPARATED' => 'Separated couple']))->values();

                foreach (['', 'CIVIL', 'COMMON LAW', 'COHABITATION', 'PARTNERS', 'RELIGIOUS', 'SEPARATED'] as $key) {
                    $key = $key === '' ? '' : self::written($key);

                    Assert::true(array_key_exists($key, $values), 'value "' . $key . '"');
                }

                Assert::same('Separated couple', $values[self::written('SEPARATED')], 'name of the added type');
                Assert::same(7, count($values), 'no more values');
            }],

            'marriage.element.canonical' => ['The value is saved in capitals; RELI is RELIGIOUS', static function (): void {
                $element = new MarriageType('Marriage type', ['SEPARATED' => 'Separated couple']);

                Assert::cases([
                    'lower case' => [self::written('COHABITATION'), $element->canonical('cohabitation')],
                    'RELI'       => [self::written('RELIGIOUS'), $element->canonical('reli')],
                    'added type' => [self::written('SEPARATED'), $element->canonical('Separated')],
                    'spaces'     => [self::written('COMMON LAW'), $element->canonical('  common law ')],
                    'accents'    => [self::written('ÑU'), (new MarriageType('x', ['ÑU' => 'ñu']))->canonical('ñu')],
                ]);
            }],
        ];
    }

    /**
     * A value as the element writes it: capitals (webtrees 2.1+) or a capital first letter (webtrees 2.0).
     */
    private static function written(string $value): string
    {
        if (WebtreesCompat::isLegacyAdvancedSearch()) {
            return mb_strtoupper(mb_substr($value, 0, 1)) . mb_strtolower(mb_substr($value, 1));
        }

        return mb_strtoupper($value);
    }
}
