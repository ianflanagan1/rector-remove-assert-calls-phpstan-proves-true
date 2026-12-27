<?php

namespace IanFlanagan\RectorRules\RemoveAssertCallsPhpstanProvesTrue\Tests\Fixture\OwnAssert;

function assert(bool $condition): void
{
}

function check(): void
{
    assert(true);
}

?>
