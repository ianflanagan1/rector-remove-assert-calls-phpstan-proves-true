<?php

namespace IanFlanagan\RectorRules\RemoveAssertCallsPhpstanProvesTrue\Tests\Fixture;

final class Order
{
}

final class Orders
{
    public function __construct(private Order $order)
    {
    }

    public function first(): Order
    {
        assert($this->order instanceof Order);

        return $this->order;
    }
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\RemoveAssertCallsPhpstanProvesTrue\Tests\Fixture;

final class Order
{
}

final class Orders
{
    public function __construct(private Order $order)
    {
    }

    public function first(): Order
    {
        return $this->order;
    }
}

?>
