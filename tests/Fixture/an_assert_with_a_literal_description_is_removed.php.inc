<?php

namespace IanFlanagan\RectorRules\RemoveAssertCallsPhpstanProvesTrue\Tests\Fixture;

/**
 * @param positive-int $n
 */
function check(int $n): int
{
    assert($n > 0, 'n is positive');
    assert(description: 'n is positive', assertion: $n > 0);

    return $n;
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\RemoveAssertCallsPhpstanProvesTrue\Tests\Fixture;

/**
 * @param positive-int $n
 */
function check(int $n): int
{
    return $n;
}

?>
