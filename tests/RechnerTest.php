<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

class RechnerTest extends TestCase
{
    private Rechner $rechner;

    protected function setUp(): void
    {
        $this->rechner = new Rechner();
    }

    public function testAddiere(): void
    {
        $actual = $this->rechner->addiere(2, 3);
        $this->assertSame(5, $actual);
    }

    public function testDividiere(): void
    {
        $actual = $this->rechner->dividiere(5, 2);
        $this->assertEquals(2.5, $actual );
    }

    public function testDivisionDurchNullWirft(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->rechner->dividiere(5, 0);
    }
}