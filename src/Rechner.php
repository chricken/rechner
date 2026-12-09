<?php
declare(strict_types=1);

class Rechner
{
    public function addiere(int $a, int $b): int
    {
        return $a + $b;
    }

    public function dividiere(int $a, int $b): float
    {
        if ($b === 0) {
            throw new InvalidArgumentException('Division durch Null');
        }
        return $a / $b;
    }
}