<?php

namespace Tests;

use App\Calculator;
use PHPUnit\Framework\TestCase;

/**
 * Step1: 見本となるテストコードです。
 *
 * 【読み方のポイント】
 * 1. テストメソッド名は test_〇〇 から始める(何をテストしているか名前でわかるようにする)
 * 2. 「準備(Arrange) → 実行(Act) → 確認(Assert)」の3ステップで書くと読みやすい
 * 3. assertSame(期待する値, 実際の値) で「一致しているか」を確認する
 */
class CalculatorTest extends TestCase
{
    private Calculator $calculator;

    // 各テストメソッドが実行される直前に、毎回自動で呼ばれる初期化処理
    protected function setUp(): void
    {
        $this->calculator = new Calculator();
    }

    public function test_add_returns_correct_sum(): void
    {
        // Act: 実行する
        $result = $this->calculator->add(1, 2);

        // Assert: 期待通りかを確認する
        $this->assertSame(3, $result);
    }

    public function test_subtract_returns_correct_difference(): void
    {
        $result = $this->calculator->subtract(5, 3);

        $this->assertSame(2, $result);
    }

    public function test_multiply_returns_correct_product(): void
    {
        $result = $this->calculator->multiply(4, 3);

        $this->assertSame(12, $result);
    }

    public function test_divide_returns_correct_quotient(): void
    {
        $result = $this->calculator->divide(10, 2);

        $this->assertSame(5.0, $result);
    }

    public function test_divide_by_zero_throws_exception(): void
    {
        // 「この処理を実行すると、この例外が発生するはず」という期待を先に書く
        $this->expectException(\InvalidArgumentException::class);

        $this->calculator->divide(10, 0);
    }
}
