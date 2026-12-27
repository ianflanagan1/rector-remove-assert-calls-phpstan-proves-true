<?php

namespace IanFlanagan\RectorRules\RemoveAssertCallsPhpstanProvesTrue\Tests\Fixture;

/**
 * @param positive-int $n
 * @param positive-int $k
 */
function check(int $n, int $k): int
{
    assert(($m = $n) > 0);
    assert(($n += 1) > 1);
    assert(($r = &$m) > 0);
    assert($n++ > 0);
    assert(++$n > 1);
    assert($m-- > 0);
    assert(--$k >= 0);

    return $n + $m + $r;
}

?>
