<?php

namespace IanFlanagan\RectorRules\RemoveAssertCallsPhpstanProvesTrue\Tests\Fixture\PropertyCode;

final class Order
{
}

/**
 * @property-read Order $order
 */
final class Magic
{
    public function __get(string $name): Order
    {
        return new Order();
    }
}

final class Plain
{
    public function __construct(public int $count)
    {
    }
}

final class Hooked
{
    public Order $order {
        get => new Order();
    }
}

function check(Magic $magic, Hooked $hooked, ?Hooked $maybe, Plain $plain): void
{
    assert($magic->order instanceof Order);
    assert($hooked->order instanceof Order);
    assert($maybe?->order !== $magic);
    assert($plain->{'count'} !== $magic);
}

?>
