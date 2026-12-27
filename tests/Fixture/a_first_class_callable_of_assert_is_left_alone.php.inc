<?php

namespace IanFlanagan\RectorRules\RemoveAssertCallsPhpstanProvesTrue\Tests\Fixture;

function firstClassCallable(): void
{
    \assert(...);
}

?>
