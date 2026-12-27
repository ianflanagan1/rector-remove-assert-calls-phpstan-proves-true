<?php

namespace IanFlanagan\RectorRules\RemoveAssertCallsPhpstanProvesTrue\Tests\Fixture;

function check(): bool
{
    $checked = assert(true);
    @assert(true);
    assert(true) or print('never');

    return assert(true) && $checked;
}

?>
