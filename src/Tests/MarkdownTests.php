<?php

declare(strict_types=1);

namespace MitalteliMiscFeatures\Tests;

use Fisharebest\Webtrees\Tree;
use MitalteliMiscFeatures\CommonMark\UidResolver;
use MitalteliMiscFeatures\Factories\MarkdownFactory;
use MitalteliMiscFeatures\Factories\MarkdownFactoryLegacy;
use MitalteliMiscFeatures\WebtreesCompat;

/**
 * Tests of the notes: #UUID# links, line breaks and what the Markdown must not allow.
 */
final class MarkdownTests
{
    private const UID = '01234567-89ab-cdef-0123-456789abcdef';

    /**
     * @return array<string,array{0:string,1:callable}>
     */
    public static function tests(): array
    {
        return [
            'notes.uid.pattern' => ['Which texts are #UUID# references', static function (): void {
                $groups = static function (string $text): ?array {
                    return preg_match('/' . UidResolver::PATTERN . '/', $text, $m) === 1 ? [$m[1], $m[2] ?? null] : null;
                };

                $hex32 = '0123456789abcdef0123456789abcdef';

                Assert::cases([
                    'with dashes'          => [[self::UID, null], $groups('#' . self::UID . '#')],
                    'without dashes'       => [[$hex32, null], $groups('#' . $hex32 . '#')],
                    'upper case'           => [[strtoupper(self::UID), null], $groups('#' . strtoupper(self::UID) . '#')],
                    'with text'            => [[self::UID, 'my text'], $groups('#' . self::UID . ':my text#')],
                    'with escaped hash'    => [[self::UID, 'a \# b'], $groups('#' . self::UID . ':a \# b#')],
                    'in a sentence'        => [[self::UID, null], $groups('See #' . self::UID . '# now')],
                    'too short'            => [null, $groups('#0123456789abcdef0123456789abcde#')],
                    'not hexadecimal'      => [null, $groups('#0123456789abcdef0123456789abcdeg#')],
                    'not closed'           => [null, $groups('#' . self::UID)],
                    'empty'                => [null, $groups('##')],
                    'a heading'            => [null, $groups('# Title')],
                    'an issue number'      => [null, $groups('issue #12 and #13')],
                ]);
            }],

            'notes.uid.linktext' => ['The text of a link: \# becomes #', static function (): void {
                Assert::cases([
                    'none'    => ['', UidResolver::linkText(null)],
                    'plain'   => ['my text', UidResolver::linkText('my text')],
                    'escaped' => ['a # b', UidResolver::linkText('a \# b')],
                    'FULLNAME' => ['FULLNAME', UidResolver::linkText('FULLNAME')],
                ]);
            }],

            'notes.lines' => ['A line break in a note is a line break in the page', static function (): void {
                if (WebtreesCompat::isLegacyAdvancedSearch()) {
                    $html = (new MarkdownFactoryLegacy(true))->markdown()->convertToHtml("one\ntwo");
                } else {
                    $html = (new MarkdownFactory())->markdown("one\ntwo");
                }

                Assert::contains('<br', $html, 'line break');
                Assert::contains('one', $html);
                Assert::contains('two', $html);
            }],

            'notes.lines.autolink' => ['The minimal Markdown (links only) keeps the line breaks too', static function (): void {
                if (WebtreesCompat::isLegacyAdvancedSearch()) {
                    $html = (new MarkdownFactoryLegacy(true))->autolink()->convertToHtml("one\ntwo");
                } else {
                    $html = (new MarkdownFactory())->autolink("one\ntwo");
                }

                Assert::contains('<br', $html);
            }],

            'notes.lines.core' => ['Line breaks as the webtrees 2.0 core does it (option off)', static function (): void {
                if (!WebtreesCompat::isLegacyAdvancedSearch()) {
                    Assert::skip('Only webtrees 2.0 has this option.');
                }

                $html = (new MarkdownFactoryLegacy(false))->markdown()->convertToHtml("one\ntwo");

                Assert::notContains('<br', $html);
            }],

            'notes.safe.html' => ['HTML written in a note is shown as text, not run', static function (): void {
                $html = self::render('<script>alert(1)</script> <img src=x onerror=alert(1)>');

                Assert::notContains('<script', $html, 'script');
                Assert::notContains('<img', $html, 'image');
            }],

            'notes.safe.links' => ['Links with javascript: or data: are not links', static function (): void {
                foreach (['[x](javascript:alert(1))', '[x](JaVaScRiPt:alert(1))', '[x](data:text/html;base64,PHNjcmlwdD4=)', '[x](vbscript:msgbox(1))'] as $text) {
                    $html = self::render($text);

                    Assert::false(preg_match('/href="\s*(javascript|data|vbscript):/i', $html) === 1, $text . ' → ' . $html);
                }

                Assert::contains('href="https://example.com"', self::render('[x](https://example.com)'), 'a normal link still works');
            }],

            'notes.hash' => ['A # that is not a reference stays as it is (with the UID links on)', static function (): void {
                $tree = TestContext::tree();

                foreach (['issue #12', 'C# language', '#tag', 'a ## b', '#' . substr(self::UID, 0, 20) . '#', 'price: 5#'] as $text) {
                    $html = trim(strip_tags(self::render($text, $tree)));

                    Assert::same($text, html_entity_decode($html), 'text ' . $text);
                }

                Assert::contains('<h1>', self::render("# Title\n\ntext", $tree), 'heading');
            }],

            'notes.uid.unknown' => ['A UUID that no record has stays as text (searches the tree: slow if it is very large)', static function (): void {
                $tree = TestContext::tree();
                $text = '#ffffffff-ffff-ffff-ffff-ffffffffffff#';
                $html = self::render($text, $tree);

                Assert::notContains('<a ', $html);
                Assert::contains('ffffffff-ffff-ffff-ffff-ffffffffffff', $html);
            }],
        ];
    }

    private static function render(string $text, ?Tree $tree = null): string
    {
        if (WebtreesCompat::isLegacyAdvancedSearch()) {
            return (new MarkdownFactoryLegacy(true))->markdown($tree)->convertToHtml($text);
        }

        return (new MarkdownFactory())->markdown($text, $tree);
    }
}
