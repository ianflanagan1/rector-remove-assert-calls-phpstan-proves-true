<?php

namespace IanFlanagan\RectorRules\RemoveAssertCallsPhpstanProvesTrue\Tests\Fixture\ElementCode;

final class Order
{
}

/**
 * @implements \ArrayAccess<string, Order>
 */
final class Orders implements \ArrayAccess
{
    public function offsetExists(mixed $offset): bool
    {
        return true;
    }

    public function offsetGet(mixed $offset): Order
    {
        return new Order();
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
    }

    public function offsetUnset(mixed $offset): void
    {
    }
}

function check(Orders $orders): void
{
    assert($orders['first'] instanceof Order);
}

?>
