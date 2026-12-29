<?php

declare(strict_types=1);

namespace MitalteliMiscFeatures\Tests;

/**
 * The list of tests.  Each suite gives: id => [title, callable].
 */
final class TestCatalog
{
    /**
     * @return array<int,array{id:string,group:string,title:string,run:callable}>
     */
    public static function all(): array
    {
        $suites = [
            'Place search'         => PlaceSearchTests::tests(),
            'Advanced search form' => HandlerTests::tests(),
            'Notes (Markdown, UID)' => MarkdownTests::tests(),
            'Marriage types'       => MarriageTypeTests::tests(),
            'Compatibility'        => CompatTests::tests(),
        ];

        $tests = [];

        foreach ($suites as $group => $suite) {
            foreach ($suite as $id => [$title, $run]) {
                $tests[] = ['id' => (string) $id, 'group' => $group, 'title' => $title, 'run' => $run];
            }
        }

        return $tests;
    }
}
