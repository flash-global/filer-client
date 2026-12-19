<?php

use PHPUnit\Framework\Assert;
use PHPUnit\Framework\Constraint\Callback;
use PHPUnit\Framework\Constraint\Constraint;

/**
 * Stand-in for the withConsecutive() mock expectation removed from PHPUnit 10:
 *
 *     ->with($this->consecutiveArguments(['first call', 1], ['second call', 2]))
 *
 * checks the arguments of each call in turn, as withConsecutive() did (loose
 * equality, or the given constraint).
 */
trait LegacyMockExpectations
{
    /**
     * @param array ...$calls expected arguments, one array per call
     *
     * @return Callback
     */
    protected function consecutiveArguments(array ...$calls)
    {
        $index = 0;

        // a variadic callback receives all the arguments of the call
        return new Callback(function (...$actual) use (&$index, $calls) {
            $call = $index++;

            foreach (isset($calls[$call]) ? $calls[$call] : [] as $position => $expected) {
                $message = sprintf('Argument #%d of call #%d does not match', $position, $call);
                Assert::assertArrayHasKey($position, $actual, $message);

                if ($expected instanceof Constraint) {
                    Assert::assertThat($actual[$position], $expected, $message);
                } else {
                    Assert::assertEquals($expected, $actual[$position], $message);
                }
            }

            return true;
        });
    }
}
