<?php

namespace IanFlanagan\RectorRules\RemoveAssertCallsPhpstanProvesTrue\Tests\Fixture\Calls;

final class Order
{
}

final class Orders
{
    public function order(): Order
    {
        return new Order();
    }

    public static function first(): Order
    {
        return new Order();
    }

    public function check(int $n, ?Orders $orders): void
    {
        assert(is_int($n));
        assert($this->order() instanceof Order);
        assert($orders?->order() !== $n);
        assert(self::first() instanceof Order);
        assert(new Order() instanceof Order);
        assert(clone $this instanceof Orders);
    }
}

?>
