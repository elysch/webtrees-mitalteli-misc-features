<?php

declare(strict_types=1);

namespace MitalteliMiscFeatures\Tests;

use Throwable;

/**
 * Runs the tests of the catalog, all or one.
 *
 * The tests only READ: they never change the data of the family trees.
 */
final class Runner
{
    public const PASSED  = 'passed';
    public const FAILED  = 'failed';
    public const ERROR   = 'error';
    public const SKIPPED = 'skipped';

    /**
     * @param string|null $only the id of one test, or null / "all" for all of them
     *
     * @return array<int,array{id:string,group:string,title:string,status:string,message:string,ms:float}>
     */
    public static function run(?string $only = null): array
    {
        $results = [];

        foreach (TestCatalog::all() as $test) {
            if ($only !== null && $only !== 'all' && $only !== $test['id']) {
                continue;
            }

            $status  = self::PASSED;
            $message = '';
            $start   = microtime(true);

            try {
                $test['run']();
            } catch (TestSkipped $exception) {
                $status  = self::SKIPPED;
                $message = $exception->getMessage();
            } catch (TestFailure $exception) {
                $status  = self::FAILED;
                $message = $exception->getMessage();
            } catch (Throwable $exception) {
                $status  = self::ERROR;
                $message = get_class($exception) . ': ' . $exception->getMessage() . ' (' . basename($exception->getFile()) . ':' . $exception->getLine() . ')';
            }

            $results[] = [
                'id'      => $test['id'],
                'group'   => $test['group'],
                'title'   => $test['title'],
                'status'  => $status,
                'message' => $message,
                'ms'      => round((microtime(true) - $start) * 1000, 1),
            ];
        }

        return $results;
    }
}
