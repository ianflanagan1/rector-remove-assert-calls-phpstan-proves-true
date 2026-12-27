<?php

namespace IanFlanagan\RectorRules\RemoveAssertCallsPhpstanProvesTrue\Tests\Fixture;

/**
 * @param positive-int $n
 */
function half(int $n): int
{
    assert($n > 0);

    return intdiv($n, 2);
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\RemoveAssertCallsPhpstanProvesTrue\Tests\Fixture;

/**
 * @param positive-int $n
 */
function half(int $n): int
{
    return intdiv($n, 2);
}

?>
