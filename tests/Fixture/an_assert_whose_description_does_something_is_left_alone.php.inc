<?php

namespace IanFlanagan\RectorRules\RemoveAssertCallsPhpstanProvesTrue\Tests\Fixture;

/**
 * @param positive-int $n
 */
function check(int $n): int
{
    assert($n > 0, sprintf('%d is positive', $n));
    assert($n > 0, new \LogicException('n is positive'));

    return $n;
}

?>
