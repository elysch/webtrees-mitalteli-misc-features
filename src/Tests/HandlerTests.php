<?php

declare(strict_types=1);

namespace MitalteliMiscFeatures\Tests;

use Fisharebest\Webtrees\Services\SearchService;
use MitalteliMiscFeatures\Http\RequestHandlers\SearchAdvancedPage;
use MitalteliMiscFeatures\WebtreesCompat;
use ReflectionClass;

/**
 * Tests of what the advanced search page accepts from the form / the URL.
 */
final class HandlerTests
{
    /**
     * @return array<string,array{0:string,1:callable}>
     */
    public static function tests(): array
    {
        return [
            'form.fields.allowed' => ['Only known fields are accepted, and only text values', static function (): void {
                $place = self::place();
                $name  = self::name();

                $clean = self::call('sanitiseFields', [[
                    $name      => 'Ana',
                    $place     => 'Oaxaca',
                    'evil<>'   => 'x',
                    'lower:x'  => 'x',
                    $name . 'X' => 'x',
                ]]);

                Assert::same('Ana', $clean[$name] ?? null, 'known name field');
                Assert::same('Oaxaca', $clean[$place] ?? null, 'known place field');
                Assert::false(isset($clean['evil<>']), 'field with symbols');
                Assert::false(isset($clean['lower:x']), 'lower case field');

                $clean = self::call('sanitiseFields', [[$name => ['a', 'b'], $place => 12, 'x' => null]]);
                Assert::same([], $clean, 'values that are not text');
            }],

            'form.fields.cleaning' => ['Control characters are removed and very long values are cut', static function (): void {
                $place = self::place();
                $max   = (new ReflectionClass(SearchAdvancedPage::class))->getConstant('MAX_VALUE_LENGTH');

                $clean = self::call('sanitiseFields', [[$place => "Oax\x00aca\x07"]]);
                Assert::same("Oaxaca", $clean[$place] ?? null, 'control characters');

                $clean = self::call('sanitiseFields', [[$place => str_repeat('a', 10000)]]);
                Assert::true(isset($clean[$place]) && mb_strlen($clean[$place]) <= $max, 'long value is cut to ' . $max);
            }],

            'form.modifiers.place' => ['Modifiers of a place field: match, ignore, list', static function (): void {
                $place  = self::place();
                $fields = [$place => 'x'];

                $clean = self::call('sanitiseModifiers', [[
                    $place . ':MATCH' => 'BEGINS',
                    $place . ':IGN'   => '0',
                    $place . ':AJAX'  => '1',
                ], $fields]);

                Assert::same('BEGINS', $clean[$place . ':MATCH'] ?? null, 'match');
                Assert::same('0', $clean[$place . ':IGN'] ?? null, 'ignore');
                Assert::same('1', $clean[$place . ':AJAX'] ?? null, 'list');
            }],

            'form.modifiers.invalid' => ['Invalid modifiers are dropped', static function (): void {
                $place  = self::place();
                $name   = self::name();
                $fields = [$place => 'x', $name => 'Ana'];

                $clean = self::call('sanitiseModifiers', [[
                    $place . ':MATCH'   => 'EVIL',
                    $place . ':IGN'     => '2',
                    $place . ':AJAX'    => 'yes',
                    $name . ':MATCH'    => 'EXACT',          // not a place field
                    'INDI:DEAT:PLAC:MATCH' => 'EXACT',       // a place field that is not searched
                    $place              => 'AND;DROP',
                ], $fields]);

                Assert::false(isset($clean[$place . ':MATCH']), 'match EVIL');
                Assert::false(isset($clean[$place . ':IGN']), 'ignore 2');
                Assert::false(isset($clean[$place . ':AJAX']), 'list yes');
                Assert::false(isset($clean[$name . ':MATCH']), 'match of a name');
                Assert::false(isset($clean['INDI:DEAT:PLAC:MATCH']), 'field not in the search');
                Assert::false(isset($clean[$place]), 'event modifier with symbols');
            }],

            'form.modifiers.defaults' => ['Name fields get EXACT and date fields get 0 when they have no modifier', static function (): void {
                $legacy = WebtreesCompat::isLegacyAdvancedSearch();
                $given  = $legacy ? 'NAME:GIVN' : 'INDI:NAME:GIVN';
                $date   = $legacy ? 'BIRT:DATE' : 'INDI:BIRT:DATE';

                $clean = self::call('sanitiseModifiers', [[], [$given => 'Ana', $date => '1900']]);

                Assert::same('EXACT', $clean[$given] ?? null, 'given names');
                Assert::same('0', $clean[$date] ?? null, 'date');
            }],

            'form.modifiers.event' => ['The event modifier of the birth and death place fields is kept', static function (): void {
                $birth = WebtreesCompat::isLegacyAdvancedSearch() ? 'BIRT:PLAC' : 'INDI:BIRT:PLAC';

                $clean = self::call('sanitiseModifiers', [[$birth => 'AND'], [$birth => 'x']]);

                Assert::same('AND', $clean[$birth] ?? null);
            }],

            'form.places.list.only' => ['Without "any text" a place that is not a number is ignored', static function (): void {
                if (WebtreesCompat::isLegacyAdvancedSearch()) {
                    Assert::skip('In webtrees 2.0 the place is always typed.');
                }

                $tree    = TestContext::tree();
                $handler = new SearchAdvancedPage(new SearchService(WebtreesCompat::treeService()), false);
                $method  = (new ReflectionClass($handler))->getMethod('searchIndividuals');
                $method->setAccessible(true);

                Assert::same([], $method->invoke($handler, $tree, ['INDI:BURI:PLAC' => 'Oaxaca'], ['INDI:BURI:PLAC:AJAX' => '0']), 'text');
                Assert::same([], $method->invoke($handler, $tree, ['INDI:BURI:PLAC' => '1x'], []), 'text that starts with a number');
            }],
        ];
    }

    private static function place(): string
    {
        return WebtreesCompat::isLegacyAdvancedSearch() ? 'BURI:PLAC' : 'INDI:BURI:PLAC';
    }

    private static function name(): string
    {
        return WebtreesCompat::isLegacyAdvancedSearch() ? 'NAME:GIVN' : 'INDI:NAME:GIVN';
    }

    /**
     * Calls a private method of the page.
     *
     * @param array<int,mixed> $arguments
     *
     * @return mixed
     */
    private static function call(string $method, array $arguments)
    {
        $handler    = new SearchAdvancedPage(new SearchService(WebtreesCompat::treeService()));
        $reflection = (new ReflectionClass($handler))->getMethod($method);
        $reflection->setAccessible(true);

        return $reflection->invokeArgs($handler, $arguments);
    }
}
