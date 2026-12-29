<?php

declare(strict_types=1);

namespace MitalteliMiscFeatures\Tests;

use MitalteliMiscFeatures\Services\PlaceSearch;
use MitalteliMiscFeatures\WebtreesCompat;

/**
 * Tests of the place fields of the advanced search (PlaceSearch).
 */
final class PlaceSearchTests
{
    /**
     * @return array<string,array{0:string,1:callable}>
     */
    public static function tests(): array
    {
        return [
            'place.normalise.ignore' => ['Names are compared ignoring case, accents and spaces', static function (): void {
                Assert::cases([
                    'case and accents'    => ['ciudad de mexico, mexico', PlaceSearch::normalise('Ciudad de México, MÉXICO')],
                    'spaces around comma' => ['a, b, c', PlaceSearch::normalise('  a ,b   ,   c  ')],
                    'inner spaces'        => ['ciudad de mexico', PlaceSearch::normalise("Ciudad \t de\n México")],
                    'ñ and ü'             => ['nandu, uber', PlaceSearch::normalise('Ñandú, Über')],
                    'empty'               => ['', PlaceSearch::normalise('')],
                    'only spaces'         => ['', PlaceSearch::normalise("  \t ")],
                    'combining accent'    => ['mexico', PlaceSearch::normalise("Me\u{0301}xico")],
                ]);
            }],

            'place.normalise.keep' => ['Without ignoring, case and accents are kept (spaces are still tidied)', static function (): void {
                Assert::cases([
                    'case and accents' => ['Ciudad de México, MÉXICO', PlaceSearch::normalise('Ciudad de México, MÉXICO', false)],
                    'spaces'           => ['a, b', PlaceSearch::normalise('  a  ,b ', false)],
                ]);
            }],

            'place.match.exact' => ['Match "Exact": the whole place name', static function (): void {
                $c = self::criterion('EXACT', 'Ciudad de México, México');

                Assert::cases([
                    'same'                   => [true, PlaceSearch::placeMatches('Ciudad de México, México', $c)],
                    'other case and accents' => [true, PlaceSearch::placeMatches('ciudad de MEXICO,mexico', $c)],
                    'a place inside it'      => [false, PlaceSearch::placeMatches('Panteón, Ciudad de México, México', $c)],
                    'a place above it'       => [false, PlaceSearch::placeMatches('México', $c)],
                    'part of the name'       => [false, PlaceSearch::placeMatches('Ciudad de México', $c)],
                ]);
            }],

            'place.match.begins' => ['Match "Begins with"', static function (): void {
                $c = self::criterion('BEGINS', 'Ciudad de');

                Assert::cases([
                    'begins'          => [true, PlaceSearch::placeMatches('Ciudad de México, México', $c)],
                    'whole name'      => [true, PlaceSearch::placeMatches('Ciudad de', $c)],
                    'ends with it'    => [false, PlaceSearch::placeMatches('Nueva Ciudad de', $c)],
                    'in another level' => [false, PlaceSearch::placeMatches('Panteón, Ciudad de México', $c)],
                    'shorter name'    => [false, PlaceSearch::placeMatches('Ciu', $c)],
                ]);
            }],

            'place.match.ends.text' => ['Match "Ends with" for text', static function (): void {
                $c = self::criterion('ENDS', 'México');

                Assert::cases([
                    'ends'             => [true, PlaceSearch::placeMatches('Ciudad de México', $c)],
                    'is the same'      => [true, PlaceSearch::placeMatches('México', $c)],
                    'ends without comma' => [true, PlaceSearch::placeMatches('Nuevo México', $c)],
                    'in the middle'    => [false, PlaceSearch::placeMatches('México, Estados Unidos', $c)],
                ]);
            }],

            'place.match.ends.list' => ['Match "Ends with" for a place of the list: whole levels only', static function (): void {
                $c = self::criterion('ENDS', 'México', true, 'id');

                Assert::cases([
                    'the place'            => [true, PlaceSearch::placeMatches('México', $c)],
                    'a place inside it'    => [true, PlaceSearch::placeMatches('Ciudad de México, México', $c)],
                    'several levels deep'  => [true, PlaceSearch::placeMatches('Panteón, Ciudad de México, México', $c)],
                    'not a whole level'    => [false, PlaceSearch::placeMatches('Nuevo México', $c)],
                    'another place'        => [false, PlaceSearch::placeMatches('Guadalajara, Jalisco', $c)],
                ]);
            }],

            'place.match.contains' => ['Match "Contains"', static function (): void {
                $c = self::criterion('CONTAINS', 'de mex');

                Assert::cases([
                    'inside'        => [true, PlaceSearch::placeMatches('Ciudad de México, México', $c)],
                    'across levels' => [true, PlaceSearch::placeMatches('Cd. de, Mexico', self::criterion('CONTAINS', 'de, mex'))],
                    'not there'     => [false, PlaceSearch::placeMatches('Guadalajara, Jalisco', $c)],
                ]);
            }],

            'place.match.case' => ['Ignoring case and accents on / off', static function (): void {
                $on  = self::criterion('CONTAINS', 'mexico', true);
                $off = self::criterion('CONTAINS', 'México', false);

                Assert::cases([
                    'ignore: accent differs'        => [true, PlaceSearch::placeMatches('Ciudad de México', $on)],
                    'ignore: case differs'          => [true, PlaceSearch::placeMatches('CIUDAD DE MEXICO', $on)],
                    'do not ignore: same spelling'  => [true, PlaceSearch::placeMatches('Ciudad de México', $off)],
                    'do not ignore: accent differs' => [false, PlaceSearch::placeMatches('Ciudad de Mexico', $off)],
                    'do not ignore: case differs'   => [false, PlaceSearch::placeMatches('Ciudad de MÉXICO', $off)],
                ]);
            }],

            'place.match.empty' => ['An empty place or an empty search never matches', static function (): void {
                foreach (['EXACT', 'BEGINS', 'ENDS', 'CONTAINS'] as $mode) {
                    Assert::false(PlaceSearch::placeMatches('', self::criterion($mode, 'México')), $mode . ': empty place');
                    Assert::false(PlaceSearch::placeMatches('México', self::criterion($mode, '')), $mode . ': empty search');
                    Assert::false(PlaceSearch::placeMatches('   ', self::criterion($mode, '  ')), $mode . ': only spaces');
                }
            }],

            'place.events' => ['Events searched by a place field (BIRT + CHR + BAPM, DEAT + BURI + CREM)', static function (): void {
                Assert::cases([
                    'birth, no modifier'     => [['BIRT'], PlaceSearch::events('INDI:BIRT:PLAC', '')],
                    'birth, OR'              => [['BIRT'], PlaceSearch::events('INDI:BIRT:PLAC', 'OR')],
                    'birth, AND'             => [['BIRT', 'CHR', 'BAPM'], PlaceSearch::events('INDI:BIRT:PLAC', 'AND')],
                    'birth, one event'       => [['CHR'], PlaceSearch::events('INDI:BIRT:PLAC', 'CHR')],
                    'birth, event of death'  => [['BIRT'], PlaceSearch::events('INDI:BIRT:PLAC', 'BURI')],
                    'death, AND'             => [['DEAT', 'BURI', 'CREM'], PlaceSearch::events('INDI:DEAT:PLAC', 'AND')],
                    'death, one event'       => [['CREM'], PlaceSearch::events('INDI:DEAT:PLAC', 'CREM')],
                    'burial, AND'            => [['BURI'], PlaceSearch::events('INDI:BURI:PLAC', 'AND')],
                    'marriage, AND'          => [['MARR'], PlaceSearch::events('FAM:MARR:PLAC', 'AND')],
                    'webtrees 2.0 names'     => [['BIRT', 'CHR', 'BAPM'], PlaceSearch::events('BIRT:PLAC', 'AND')],
                    'not a place field'      => [[], PlaceSearch::events('INDI:NAME:GIVN', 'AND')],
                ]);
            }],

            'place.fields' => ['Which field names are place fields (and which are not)', static function (): void {
                $scope = static function (string $name): ?string {
                    $parsed = PlaceSearch::parse($name);

                    return $parsed === null ? null : $parsed['scope'] . ':' . $parsed['event'];
                };

                Assert::cases([
                    'INDI:BURI:PLAC'       => ['INDI:BURI', $scope('INDI:BURI:PLAC')],
                    'BURI:PLAC (2.0)'      => ['INDI:BURI', $scope('BURI:PLAC')],
                    'FAM:MARR:PLAC'        => ['FAM:MARR', $scope('FAM:MARR:PLAC')],
                    'FAMS:MARR:PLAC (2.0)' => ['FAM:MARR', $scope('FAMS:MARR:PLAC')],
                    'a date'               => [null, $scope('INDI:BIRT:DATE')],
                    'a name'               => [null, $scope('INDI:NAME:GIVN')],
                    'a parent (2.0)'       => [null, $scope('FAMC:HUSB:PLAC')],
                    'FAMC:PLAC'            => [null, $scope('FAMC:PLAC')],
                    'lower case'           => [null, $scope('indi:buri:plac')],
                    'with SQL'             => [null, $scope("INDI:BURI:PLAC' OR 1=1")],
                    'tag too long'         => [null, $scope('INDI:ABCDEFGHIJK:PLAC')],
                    'empty'                => [null, $scope('')],
                    'new line at the end'  => [null, $scope("INDI:BURI:PLAC\n")],
                ]);
            }],

            'place.split' => ['The place fields are separated from the other fields', static function (): void {
                [$other, $places] = PlaceSearch::split(['INDI:NAME:GIVN' => 'Ana', 'INDI:BURI:PLAC' => 'x', 'INDI:BIRT:DATE' => '1900', 'FAM:MARR:PLAC' => 'y']);

                Assert::same(['INDI:NAME:GIVN' => 'Ana', 'INDI:BIRT:DATE' => '1900'], $other, 'other fields');
                Assert::same(['INDI:BURI:PLAC' => 'x', 'FAM:MARR:PLAC' => 'y'], $places, 'place fields');
                Assert::same([[], []], PlaceSearch::split([]), 'no fields');
            }],

            'place.mode.defaults' => ['Match and ignore case: defaults and invalid values', static function (): void {
                $f = 'INDI:BURI:PLAC';

                Assert::cases([
                    'default'            => ['CONTAINS', PlaceSearch::matchMode($f, [], false)],
                    'chosen'             => ['BEGINS', PlaceSearch::matchMode($f, [$f . ':MATCH' => 'BEGINS'], false)],
                    'invalid'            => ['CONTAINS', PlaceSearch::matchMode($f, [$f . ':MATCH' => 'EVIL'], false)],
                    'lower case'         => ['CONTAINS', PlaceSearch::matchMode($f, [$f . ':MATCH' => 'exact'], false)],
                    'old value SUB'      => ['CONTAINS', PlaceSearch::matchMode($f, [$f . ':MATCH' => 'SUB'], false)],
                    'ignore: default'    => [true, PlaceSearch::ignoreCase($f, [])],
                    'ignore: off'        => [false, PlaceSearch::ignoreCase($f, [$f . ':IGN' => '0'])],
                    'ignore: on'         => [true, PlaceSearch::ignoreCase($f, [$f . ':IGN' => '1'])],
                    'ignore: garbage'    => [true, PlaceSearch::ignoreCase($f, [$f . ':IGN' => 'no'])],
                    'other field choice' => [true, PlaceSearch::ignoreCase($f, ['FAM:MARR:PLAC:IGN' => '0'])],
                ]);
            }],

            'place.list' => ['A number is the id of a place of the list (webtrees 2.1+), anything else is text', static function (): void {
                $f      = 'INDI:BURI:PLAC';
                $legacy = WebtreesCompat::isLegacyAdvancedSearch();

                Assert::cases([
                    'number'                   => [!$legacy, PlaceSearch::usesList($f, [], '12')],
                    'number, list chosen'      => [!$legacy, PlaceSearch::usesList($f, [$f . ':AJAX' => '1'], '12')],
                    'number, text chosen'      => [false, PlaceSearch::usesList($f, [$f . ':AJAX' => '0'], '12')],
                    'text'                     => [false, PlaceSearch::usesList($f, [], 'Mexico')],
                    'text with a number'       => [false, PlaceSearch::usesList($f, [], '12 Calle Sur')],
                    'number with spaces'       => [false, PlaceSearch::usesList($f, [], ' 12')],
                    'negative number'          => [false, PlaceSearch::usesList($f, [], '-12')],
                    'number too long'          => [false, PlaceSearch::usesList($f, [], '1234567890123456789')],
                    'empty'                    => [false, PlaceSearch::usesList($f, [], '')],
                ]);
            }],

            'place.search.modes' => ['Search in individuals: each match mode, case and accents', static function (): void {
                $tree = TestContext::tree();
                $f    = 'INDI:BURI:PLAC';
                $a    = TestContext::individual('TA1', [['BURI', 'Panteón Jardín, Ciudad de México, México']]);
                $b    = TestContext::individual('TA2', [['BURI', 'Ciudad de México, México']]);
                $c    = TestContext::individual('TA3', [['BURI', 'ciudad de mexico, mexico']]);
                $d    = TestContext::individual('TA4', [['BURI', 'Guadalajara, Jalisco, México']]);
                $all  = [$a, $b, $c, $d];

                $run = static function (string $value, string $match, bool $ignore) use ($tree, $f, $all): string {
                    $found = PlaceSearch::search($tree, [$f => $value], [$f . ':AJAX' => '0', $f . ':MATCH' => $match, $f . ':IGN' => $ignore ? '1' : '0'], $all);

                    return implode(',', array_map(static function ($i): string { return $i->xref(); }, $found));
                };

                Assert::cases([
                    'contains, ignore'           => ['TA1,TA2,TA3', $run('CIUDAD DE MEXICO', 'CONTAINS', true)],
                    'contains, do not ignore'    => ['TA1,TA2', $run('Ciudad de México', 'CONTAINS', false)],
                    'exact, ignore'              => ['TA2,TA3', $run('ciudad de mexico, mexico', 'EXACT', true)],
                    'exact, do not ignore'       => ['TA2', $run('Ciudad de México, México', 'EXACT', false)],
                    'begins, ignore'             => ['TA2,TA3', $run('CIUDAD', 'BEGINS', true)],
                    'ends, ignore'               => ['TA1,TA2,TA3,TA4', $run('mexico', 'ENDS', true)],
                    'ends, do not ignore'        => ['TA1,TA2,TA4', $run('México', 'ENDS', false)],
                    'nothing'                    => ['', $run('Monterrey', 'CONTAINS', true)],
                ]);
            }],

            'place.search.events' => ['Search in individuals: events (only its own event, or BIRT + CHR + BAPM)', static function (): void {
                $tree = TestContext::tree();
                $a    = TestContext::individual('TB1', [['CHR', 'Oaxaca']]);
                $b    = TestContext::individual('TB2', [['BIRT', 'Oaxaca']]);
                $c    = TestContext::individual('TB3', [['DEAT', 'Oaxaca']]);
                $d    = TestContext::individual('TB4', [['BIRT', 'Puebla'], ['BAPM', 'Oaxaca']]);
                $all  = [$a, $b, $c, $d];
                $f    = 'INDI:BIRT:PLAC';

                $run = static function (array $modifiers) use ($tree, $f, $all): string {
                    $found = PlaceSearch::search($tree, [$f => 'Oaxaca'], $modifiers + [$f . ':AJAX' => '0'], $all);

                    return implode(',', array_map(static function ($i): string { return $i->xref(); }, $found));
                };

                Assert::cases([
                    'birth only'           => ['TB2', $run([])],
                    'birth + christening + baptism' => ['TB1,TB2,TB4', $run([$f => 'AND'])],
                    'christening only'     => ['TB1', $run([$f => 'CHR'])],
                    'a death is not a birth' => ['TB1,TB2,TB4', $run([$f => 'AND'])],
                ]);
            }],

            'place.search.fields' => ['Search in individuals: several place fields, blank fields, no individuals', static function (): void {
                $tree = TestContext::tree();
                $a    = TestContext::individual('TC1', [['BIRT', 'Oaxaca'], ['DEAT', 'Puebla']]);
                $b    = TestContext::individual('TC2', [['BIRT', 'Oaxaca'], ['DEAT', 'Oaxaca']]);
                $mods = ['INDI:BIRT:PLAC:AJAX' => '0', 'INDI:DEAT:PLAC:AJAX' => '0'];

                $xrefs = static function (array $found): string {
                    return implode(',', array_map(static function ($i): string { return $i->xref(); }, $found));
                };

                Assert::cases([
                    'both fields must match' => ['TC1', $xrefs(PlaceSearch::search($tree, ['INDI:BIRT:PLAC' => 'Oaxaca', 'INDI:DEAT:PLAC' => 'Puebla'], $mods, [$a, $b]))],
                    'one field'              => ['TC1,TC2', $xrefs(PlaceSearch::search($tree, ['INDI:BIRT:PLAC' => 'Oaxaca'], $mods, [$a, $b]))],
                    'blank field is ignored' => ['TC1,TC2', $xrefs(PlaceSearch::search($tree, ['INDI:BIRT:PLAC' => '   '], $mods, [$a, $b]))],
                    'no place fields'        => ['TC1,TC2', $xrefs(PlaceSearch::search($tree, [], $mods, [$a, $b]))],
                    'no individuals'         => ['', $xrefs(PlaceSearch::search($tree, ['INDI:BIRT:PLAC' => 'Oaxaca'], $mods, []))],
                    'individual without the event' => ['', $xrefs(PlaceSearch::search($tree, ['INDI:BURI:PLAC' => 'Oaxaca'], ['INDI:BURI:PLAC:AJAX' => '0'], [$a, $b]))],
                ]);
            }],

            'place.search.unknown' => ['A place of the list that does not exist finds nothing', static function (): void {
                if (WebtreesCompat::isLegacyAdvancedSearch()) {
                    Assert::skip('webtrees 2.0 has no list of places.');
                }

                $tree = TestContext::tree();
                $a    = TestContext::individual('TD1', [['BURI', 'Oaxaca']]);

                Assert::same([], PlaceSearch::search($tree, ['INDI:BURI:PLAC' => '2147483647'], ['INDI:BURI:PLAC:AJAX' => '1'], [$a]));
            }],

            'place.search.hostile' => ['Strange text in a place field does not break the search', static function (): void {
                $tree = TestContext::tree();
                $a    = TestContext::individual('TE1', [['BURI', "O'Brien's farm, 100% sure_"]]);
                $f    = 'INDI:BURI:PLAC';

                foreach (["' OR 1=1 --", '%%', '__', '\\', '<script>alert(1)</script>', "line\nbreak", str_repeat('x', 5000)] as $text) {
                    $found = PlaceSearch::search($tree, [$f => $text], [$f . ':AJAX' => '0'], [$a]);

                    Assert::same([], $found, 'text ' . json_encode(mb_substr($text, 0, 20)));
                }

                Assert::same(1, count(PlaceSearch::search($tree, [$f => "O'Brien's"], [$f . ':AJAX' => '0'], [$a])), 'apostrophe');
                Assert::same(1, count(PlaceSearch::search($tree, [$f => '100% sure_'], [$f . ':AJAX' => '0'], [$a])), '% and _ are text');
            }],
        ];
    }

    /**
     * @return array{target:array{mode:string,name:string,id:int,raw:string},match:string,ignore:bool,needle:string}
     */
    private static function criterion(string $match, string $needle, bool $ignore = true, string $mode = 'text'): array
    {
        return [
            'target' => ['mode' => $mode, 'name' => $needle, 'id' => 0, 'raw' => $needle],
            'match'  => $match,
            'ignore' => $ignore,
            'needle' => PlaceSearch::normalise($needle, $ignore),
        ];
    }
}
