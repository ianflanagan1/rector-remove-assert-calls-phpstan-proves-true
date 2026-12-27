<?php

namespace IanFlanagan\RectorRules\RemoveAssertCallsPhpstanProvesTrue\Tests\Fixture;

final class Basket
{
    /**
     * @param positive-int $count
     */
    public function check(int $count): int
    {
        \assert($count > 0);
        ASSERT($count > 0);

        return $count;
    }
}

?>
-----
<?php

namespace IanFlanagan\RectorRules\RemoveAssertCallsPhpstanProvesTrue\Tests\Fixture;

final class Basket
{
    /**
     * @param positive-int $count
     */
    public function check(int $count): int
    {
        return $count;
    }
}

?>
