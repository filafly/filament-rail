<?php

namespace Filafly\Rail\Tests;

use PHPUnit\Framework\TestCase;
use Symfony\Component\Process\Process;

/*
 * CI fails on code Pint would reformat (`pint --test`), but the ship gate only
 * runs the test suite. Checking it here makes the gate fail on the same thing
 * CI fails on. GitHub Actions already runs Pint as its own step, so it is
 * skipped there.
 */
class PintTest extends TestCase
{
    public function test_pint_finds_nothing_to_reformat(): void
    {
        if (getenv('GITHUB_ACTIONS') === 'true') {
            $this->markTestSkipped('CI runs Pint as its own step.');
        }

        $process = new Process(
            [PHP_BINARY, 'vendor/bin/pint', '--test'],
            dirname(__DIR__),
            timeout: 300,
        );
        $process->run();

        $this->assertTrue(
            $process->isSuccessful(),
            "Pint would reformat files (run `composer format`):\n".$process->getOutput().$process->getErrorOutput(),
        );
    }
}
