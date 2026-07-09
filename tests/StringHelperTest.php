<?php

namespace Tests;

use App\StringHelper;
use PHPUnit\Framework\TestCase;

/**
 * Step2: 演習用のテストコードです。
 *
 * reverse() / toUpperFirstLetter() のテストは完成済みです。まずはここを読んで、
 * どんな書き方をしているか確認してください。
 *
 * countVowels() / isPalindrome() のテストは【未完成】です。
 * コメントのヒントを見ながら、自分でテストコードを完成させ、
 * 対応する src/StringHelper.php の実装も完成させてください。
 *
 * 【進め方の例(TDD風)】
 * 1. まずテストコード(assert の中身)を書く
 * 2. ./vendor/bin/phpunit を実行して「レッド(失敗)」になることを確認する
 * 3. src/StringHelper.php を実装する
 * 4. 再度実行して「グリーン(成功)」になることを確認する
 */
class StringHelperTest extends TestCase
{
    private StringHelper $stringHelper;

    protected function setUp(): void
    {
        $this->stringHelper = new StringHelper();
    }

    public function test_reverse_returns_reversed_string(): void
    {
        $result = $this->stringHelper->reverse('hello');

        $this->assertSame('olleh', $result);
    }

    public function test_upper_first_letter_capitalizes_first_character(): void
    {
        $result = $this->stringHelper->toUpperFirstLetter('hello world');

        $this->assertSame('Hello world', $result);
    }

    /**
     * 【演習1】countVowels() のテスト
     *
     * TODO: assertSame() の第1引数(期待する値)を、正しい数値に書き換えてください。
     * "hello" に含まれる母音(a,i,u,e,o)はいくつでしょうか?
     */
    public function test_count_vowels_counts_correctly(): void
    {
        $result = $this->stringHelper->countVowels('hello');

        // TODO: 0 の部分を正しい期待値に修正する
        $this->assertSame(0, $result);
    }

    /**
     * 【演習1・追加】大文字が混ざっていても正しく数えられるかのテスト
     * すでに書いてあります。実装が正しければこのテストも通るはずです。
     */
    public function test_count_vowels_is_case_insensitive(): void
    {
        $result = $this->stringHelper->countVowels('HELLO');

        $this->assertSame(2, $result);
    }

    /**
     * 【演習2】isPalindrome() のテスト(回文になっているパターン)
     *
     * TODO: assertTrue の中身は "level" が回文であることを確認する内容です。
     *       まずはこのテストをこのまま使ってOKです。
     */
    public function test_is_palindrome_returns_true_for_palindrome(): void
    {
        $result = $this->stringHelper->isPalindrome('level');

        $this->assertTrue($result);
    }

    /**
     * 【演習2・追加】回文になっていないパターンのテストを、自分で書いてみましょう。
     *
     * TODO: 下記のコメントアウトを解除し、"hello" のような回文ではない文字列を使って
     *       assertFalse() でテストを完成させてください。
     */
    public function test_is_palindrome_returns_false_for_non_palindrome(): void
    {
        // $result = $this->stringHelper->isPalindrome('???ここに文字列を入れる???');
        // $this->assertFalse($result);

        $this->markTestIncomplete('この演習テストをTODOに沿って完成させてください。');
    }
}
