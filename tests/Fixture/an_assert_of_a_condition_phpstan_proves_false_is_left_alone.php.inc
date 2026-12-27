<?php

namespace IanFlanagan\RectorRules\RemoveAssertCallsPhpstanProvesTrue\Tests\Fixture;

function check(int $n): void
{
    assert(false);
    assert(is_string($n));
}

?>
