<?php

namespace IanFlanagan\RectorRules\RemoveAssertCallsPhpstanProvesTrue\Tests\Fixture;

/**
 * @param positive-int $n
 */
function check(int $n): int
{
    // the caller passes a count
    assert($n > 0);
    /** checked by the caller */
    assert($n > 0);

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
    // the caller passes a count

    /** checked by the caller */


    return $n;
}

?>
