<?php

namespace App;

/**
 * Step2: 演習用クラスです。
 *
 * reverse() と toUpperFirstLetter() はすでに実装済みです。
 * まずは tests/StringHelperTest.php の対応するテストを読んで、
 * 「実装コード ⇔ テストコード」の対応関係を確認してください。
 *
 * countVowels() と isPalindrome() は【未実装】です。
 * tests/StringHelperTest.php 側の TODO を見ながら、
 * 「テストを先に書く → 実装する → テストを通す」の流れを体験してみましょう。
 */
class StringHelper
{
    /**
     * 文字列を逆順にする(実装済み・お手本)
     */
    public function reverse(string $text): string
    {
        return strrev($text);
    }

    /**
     * 文字列の先頭1文字だけを大文字にする(実装済み・お手本)
     * 例: "hello world" -> "Hello world"
     */
    public function toUpperFirstLetter(string $text): string
    {
        return ucfirst($text);
    }

    /**
     * 【演習1】文字列に含まれる母音(a, i, u, e, o)の数を数える
     * 例: countVowels("hello") -> 2 ( e と o )
     * 大文字小文字は区別しないものとする(例: "Hello" -> 2)
     *
     * TODO: 下記を実装してください。今は仮で 0 を返しているだけです。
     */
    public function countVowels(string $text): int
    {
        // ヒント: strtolower() で小文字に揃えてから、
        //         str_split() や substr_count() を使うと数えやすいです。
        return 0;
    }

    /**
     * 【演習2】文字列が回文(前から読んでも後ろから読んでも同じ文字列)かどうかを判定する
     * 例: isPalindrome("level") -> true
     * 例: isPalindrome("hello") -> false
     *
     * TODO: 下記を実装してください。今は仮で false を返しているだけです。
     */
    public function isPalindrome(string $text): bool
    {
        // ヒント: 自分自身を reverse() したものと比較すると判定できます。
        //         このクラスの reverse() メソッドは $this->reverse() で呼び出せます。
        return false;
    }
}
