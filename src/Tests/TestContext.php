<?php

declare(strict_types=1);

namespace MitalteliMiscFeatures\Tests;

use Fisharebest\Webtrees\Individual;
use Fisharebest\Webtrees\Registry;
use Fisharebest\Webtrees\Tree;
use MitalteliMiscFeatures\WebtreesCompat;

/**
 * What the tests need from webtrees.
 */
final class TestContext
{
    /**
     * Any family tree (read only), or a skipped test if there is none.
     */
    public static function tree(): Tree
    {
        foreach (WebtreesCompat::treeService()->all() as $tree) {
            return $tree;
        }

        throw new TestSkipped('There is no family tree in this database.');
    }

    /**
     * An individual that exists only in memory (nothing is saved).
     *
     * @param array<int,array{0:string,1:string}> $events [tag, place] pairs, e.g. ['BURI', 'Ciudad de México, México']
     */
    public static function individual(string $xref, array $events): Individual
    {
        $gedcom = '0 @' . $xref . "@ INDI\n1 NAME Test /Person/\n1 SEX F";

        foreach ($events as [$tag, $place]) {
            $gedcom .= "\n1 " . $tag . "\n2 PLAC " . $place;
        }

        return Registry::individualFactory()->new($xref, $gedcom, null, self::tree());
    }
}
