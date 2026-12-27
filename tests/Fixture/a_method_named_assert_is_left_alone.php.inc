<?php

namespace IanFlanagan\RectorRules\RemoveAssertCallsPhpstanProvesTrue\Tests\Fixture;

final class Checker
{
    public function assert(bool $condition): void
    {
    }

    public function check(): void
    {
        $this->assert(true);
        self::assertStatic(true);
    }

    public static function assertStatic(bool $condition): void
    {
    }
}

?>
