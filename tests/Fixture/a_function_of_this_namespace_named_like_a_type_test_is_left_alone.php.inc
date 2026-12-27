<?php

namespace IanFlanagan\RectorRules\RemoveAssertCallsPhpstanProvesTrue\Tests\Fixture\OwnIsInt;

function is_int(mixed $value): bool
{
    return true;
}

function check(int $n): void
{
    assert(is_int($n));
}

?>
