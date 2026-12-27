<?php

namespace IanFlanagan\RectorRules\RemoveAssertCallsPhpstanProvesTrue\Tests\Fixture\CountCountable;

final class Orders implements \Countable
{
    /**
     * @return positive-int
     */
    public function count(): int
    {
        return 1;
    }

    public function size(): int
    {
        return 1;
    }
}

function check(Orders $orders): void
{
    assert(count($orders) >= 0);
    assert(sizeof($orders) >= 0);
    assert(is_int($orders->size()));
    assert(is_int(...) instanceof \Closure);
}

?>
