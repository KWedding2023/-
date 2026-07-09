<?php

namespace App;

/**
 * Step1: まずはこのクラスと、対になる tests/CalculatorTest.php を
 * セットで読んで「テストコードの書き方」に慣れましょう。
 * このファイルは完成済みなので、編集する必要はありません。
 */
class Calculator
{
    public function add(int $a, int $b): int
    {
        return $a + $b;
    }

    public function subtract(int $a, int $b): int
    {
        return $a - $b;
    }

    public function multiply(int $a, int $b): int
    {
        return $a * $b;
    }

    public function divide(int $a, int $b): float
    {
        if ($b === 0) {
            throw new \InvalidArgumentException('0で割ることはできません');
        }

        return $a / $b;
    }
}
