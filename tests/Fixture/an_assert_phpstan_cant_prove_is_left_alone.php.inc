<?php

namespace IanFlanagan\RectorRules\RemoveAssertCallsPhpstanProvesTrue\Tests\Fixture;

function third(int $n): int
{
    assert($n > 0);

    return intdiv($n, 3);
}

?>
