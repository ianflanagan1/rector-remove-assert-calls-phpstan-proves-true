<?php

namespace IanFlanagan\RectorRules\RemoveAssertCallsPhpstanProvesTrue\Tests\Fixture\Unreachable;

final class Cash
{
}

final class Card
{
}

function fee(Cash|Card $payment): int
{
    if ($payment instanceof Cash) {
        return 0;
    }

    if ($payment instanceof Card) {
        return 2;
    }

    assert($payment instanceof Cash);

    return 1;
}

?>
