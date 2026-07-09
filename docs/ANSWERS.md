# 解答例

⚠️ 必ず自分で手を動かして挑戦してから見てください。
先に答えを見てしまうと、テストコードを書く力が身につきません。

---

## Step2: StringHelper の解答例

### tests/StringHelperTest.php の該当部分

```php
public function test_count_vowels_counts_correctly(): void
{
    $result = $this->stringHelper->countVowels('hello');

    $this->assertSame(2, $result); // e と o の2つ
}
```

```php
public function test_is_palindrome_returns_false_for_non_palindrome(): void
{
    $result = $this->stringHelper->isPalindrome('hello');

    $this->assertFalse($result);
}
```

### src/StringHelper.php の該当部分

```php
public function countVowels(string $text): int
{
    $text = strtolower($text);
    $vowels = ['a', 'i', 'u', 'e', 'o'];
    $count = 0;

    foreach (str_split($text) as $char) {
        if (in_array($char, $vowels, true)) {
            $count++;
        }
    }

    return $count;
}

public function isPalindrome(string $text): bool
{
    return $text === $this->reverse($text);
}
```

---

## Step3: TaxCalculator の解答例(一例)

### 仕様(README.mdより)

- `calculate(int $price, float $taxRate): int` で税込み価格(円未満切り捨て)を返す
- 税率はデフォルトで 0.10 (10%)
- 価格がマイナスの場合は `InvalidArgumentException` を投げる

### src/TaxCalculator.php

```php
<?php

namespace App;

class TaxCalculator
{
    public function calculate(int $price, float $taxRate = 0.10): int
    {
        if ($price < 0) {
            throw new \InvalidArgumentException('価格はマイナスにできません');
        }

        return (int) floor($price * (1 + $taxRate));
    }
}
```

### tests/TaxCalculatorTest.php

```php
<?php

namespace Tests;

use App\TaxCalculator;
use PHPUnit\Framework\TestCase;

class TaxCalculatorTest extends TestCase
{
    private TaxCalculator $taxCalculator;

    protected function setUp(): void
    {
        $this->taxCalculator = new TaxCalculator();
    }

    public function test_calculate_applies_default_tax_rate(): void
    {
        $result = $this->taxCalculator->calculate(1000);

        $this->assertSame(1100, $result);
    }

    public function test_calculate_applies_custom_tax_rate(): void
    {
        $result = $this->taxCalculator->calculate(1000, 0.08);

        $this->assertSame(1080, $result);
    }

    public function test_calculate_rounds_down_to_integer(): void
    {
        // 999 * 1.10 = 1098.9 -> 切り捨てで1098円になるはず
        $result = $this->taxCalculator->calculate(999);

        $this->assertSame(1098, $result);
    }

    public function test_calculate_throws_exception_for_negative_price(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        $this->taxCalculator->calculate(-100);
    }
}
```

自分の解答と見比べて、書き方が違っていても「テストの目的・観点」が近ければ問題ありません。
複数の書き方があるのが普通なので、正解は1つではないと考えてください。
