<?php

declare(strict_types=1);

namespace MitalteliMiscFeatures\Tests;

use Fisharebest\Webtrees\Services\TreeService;
use Fisharebest\Webtrees\Webtrees;
use MitalteliMiscFeatures\WebtreesCompat;

/**
 * Tests of the compatibility with the webtrees version, and of the files of the module.
 */
final class CompatTests
{
    /**
     * @return array<string,array{0:string,1:callable}>
     */
    public static function tests(): array
    {
        return [
            'compat.version' => ['The webtrees generation is detected from the code, not only from the version number', static function (): void {
                $legacy = version_compare(Webtrees::VERSION, '2.1.0', '<');

                Assert::same($legacy, WebtreesCompat::isLegacyAdvancedSearch(), 'webtrees 2.0 = ' . Webtrees::VERSION);
                Assert::same(version_compare(Webtrees::VERSION, '2.3.0-dev', '>='), WebtreesCompat::isV23() , 'webtrees 2.3');
            }],

            'compat.db' => ['The database class exists and has the query methods of this version', static function (): void {
                $db = WebtreesCompat::db();

                Assert::true(class_exists($db), $db . ' exists');
                Assert::true(method_exists($db, WebtreesCompat::isV23() ? 'query' : 'table'), 'query method');
            }],

            'compat.treeservice' => ['A TreeService can be created and lists the trees', static function (): void {
                $service = WebtreesCompat::treeService();

                Assert::true($service instanceof TreeService, 'TreeService');
                Assert::true(is_iterable($service->all()), 'trees');
            }],

            'compat.normalize' => ['Search text without accents', static function (): void {
                Assert::cases([
                    'accents' => ['nandu uber', mb_strtolower(WebtreesCompat::normalize('Ñandú Über'))],
                    'plain'   => ['abc', WebtreesCompat::normalize('abc')],
                    'empty'   => ['', WebtreesCompat::normalize('')],
                ]);
            }],

            'compat.settings' => ['The settings that do nothing in this webtrees version are marked as not available', static function (): void {
                $legacy    = WebtreesCompat::isLegacyAdvancedSearch();
                $available = \MitalteliMiscFeatures\MitalteliMiscFeaturesModule::availableSettings();

                Assert::cases([
                    'line breaks: webtrees 2.0 only'         => [$legacy, $available['line_breaks']],
                    'any text in places: webtrees 2.1+ only' => [!$legacy, $available['free_text_places']],
                    'advanced search'                        => [true, $available['advanced_search']],
                    'UID links'                              => [true, $available['uid_links']],
                    'marriage types'                         => [true, $available['marriage_types']],
                ]);
            }],

            'compat.views' => ['The templates of this webtrees generation exist', static function (): void {
                $folder = dirname(__DIR__, 2) . '/resources/' . (WebtreesCompat::isV23() ? 'views-2.3' : (WebtreesCompat::isLegacyAdvancedSearch() ? 'views-2.0' : 'views'));

                foreach (['search-advanced-page', 'search-advanced-field', 'search-results', 'lists/individuals-table', 'settings'] as $view) {
                    Assert::true(is_file($folder . '/' . $view . '.phtml'), $view . '.phtml in ' . basename($folder));
                }
            }],

            'compat.lang' => ['The translation files are valid and have the same texts as the English one', static function (): void {
                $folder   = dirname(__DIR__, 2) . '/resources/lang';
                $load     = static function (string $file): array {
                    $text = (string) file_get_contents($file);

                    if (strncmp($text, "\xEF\xBB\xBF", 3) === 0) {
                        throw new TestFailure(basename($file) . ' starts with a BOM');
                    }

                    $texts = include $file;

                    if (!is_array($texts)) {
                        throw new TestFailure(basename($file) . ' does not return an array');
                    }

                    return $texts;
                };

                $english  = array_keys($load($folder . '/en.php'));
                $problems = [];

                foreach (glob($folder . '/*.php') ?: [] as $file) {
                    $texts = $load($file);

                    foreach ($english as $key) {
                        if (!isset($texts[$key]) || $texts[$key] === '') {
                            $problems[] = basename($file) . ': ' . mb_substr($key, 0, 40);
                        }
                    }
                }

                Assert::same([], $problems, 'missing texts');
            }],
        ];
    }
}
