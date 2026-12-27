<?php

namespace IanFlanagan\RectorRules\RemoveAssertCallsPhpstanProvesTrue\Tests\Fixture;

function check(int $n): void
{
    var_dump(true);
    $callee = 'assert';
    $callee(true);
}

?>
