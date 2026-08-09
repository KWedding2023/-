# Qiita記事
https://qiita.com/suneo46/items/61942364cacfaa22c7f5

# PHP Testing Practice 🧪

PHPのテストコード(PHPUnit)を、**実際に手を動かしながら**学ぶための練習用リポジトリです。
初学者向けに「読む→書く→確認する」の3ステップで段階的に構成されています。

---

## 🎯 このリポジトリで体験できること

1. すでに書かれたテストコードを読んで、書き方のパターンに慣れる(Step1)
2. 一部が未完成のテストコードを、自分で完成させる(Step2)
3. 仕様だけを見て、テストコードを完全に自分で書いてみる(Step3・TDD体験)

---

## 📦 セットアップ手順

### 前提条件

以下がインストールされている必要があります。

- PHP 8.0以上
- Composer

確認コマンド:

```bash
php -v
composer -v
```

### 1. リポジトリを取得する

```bash
git clone <このリポジトリのURL>
cd php-testing-practice
```

(zipでダウンロードした場合は、展開してそのフォルダに `cd` してください)

### 2. 依存パッケージ(PHPUnit)をインストールする

```bash
composer install
```

これにより `vendor/` フォルダが作成され、PHPUnitが使えるようになります。

### 3. テストを実行してみる

```bash
./vendor/bin/phpunit
```

最初に実行した時点では、Step2・Step3が未完成のため、いくつかテストが失敗(赤)または
「未完成(Incomplete)」と表示されます。**これは正常です。** これから直していきます。

---

## 📁 フォルダ構成

```
php-testing-practice/
├── composer.json
├── phpunit.xml
├── README.md            ← このファイル
├── src/
│   ├── Calculator.php        (Step1: 完成済み・お手本)
│   ├── StringHelper.php      (Step2: 一部未実装・演習)
│   └── TaxCalculator.php     (Step3: 仕様のみ・応用演習)
├── tests/
│   ├── CalculatorTest.php       (Step1: 完成済み・お手本)
│   ├── StringHelperTest.php     (Step2: 一部未完成・演習)
│   └── TaxCalculatorTest.php    (Step3: 空・応用演習)
└── docs/
    └── ANSWERS.md         (演習の解答例。まずは自分で挑戦してから見てください)
```

---

## 🪜 学習の進め方

### ✅ Step1: お手本を読んで「型」を知る

`src/Calculator.php` と `tests/CalculatorTest.php` をセットで開いてください。

- 実装コードに対して、どういうテストコードが書かれているかを見比べる
- `./vendor/bin/phpunit --filter CalculatorTest` を実行し、全部グリーンになることを確認する

```bash
./vendor/bin/phpunit --filter CalculatorTest
```

**🔥 発展課題**: `src/Calculator.php` の `add` メソッドの中身をわざと `$a + $b + 1` のように壊してみて、
テストを実行し直してください。どんなエラーメッセージが出るか確認したら、元に戻しましょう。

---

### ✅ Step2: 一部未完成のテストコードを完成させる

`src/StringHelper.php` の `countVowels()` と `isPalindrome()` は未実装です。
対応する `tests/StringHelperTest.php` にはTODOコメントとヒントが書かれています。

**進め方:**

1. `tests/StringHelperTest.php` 内のTODOコメントを読み、テストコードを完成させる
2. 一度テストを実行し、失敗する(レッド)ことを確認する

   ```bash
   ./vendor/bin/phpunit --filter StringHelperTest
   ```

3. `src/StringHelper.php` の該当メソッドを実装する
4. 再度テストを実行し、グリーンになるまで繰り返す

わからなくなったら `docs/ANSWERS.md` を確認してください。

---

### ✅ Step3: 仕様書だけを見て、ゼロからTDDに挑戦する

`src/TaxCalculator.php` と `tests/TaxCalculatorTest.php` はほぼ空の状態です。
以下の**仕様**だけを頼りに、自分でテストコード→実装コードの順に書いてみてください。

#### Step3の仕様: 税込み価格を計算する `TaxCalculator` クラス

- メソッド名や引数の型は自由に設計してOKです(例: `calculate(int $price, float $taxRate): int` など)
- 主な要件は以下の通りです
  - 税抜き価格と税率を受け取り、税込み価格を返す
  - 税率を指定しなかった場合は、10%(0.10)がデフォルトで適用される
  - 計算結果の円未満は切り捨てる
  - 価格にマイナスの値が渡された場合は、例外(`InvalidArgumentException`)を投げる

**進め方のおすすめ(TDD):**

1. まず「正常系」のテスト(例: 1000円 → 1100円になるはず)を1つ書く
2. テストを実行し、失敗することを確認する(まだ実装していないので当然失敗します)
3. テストが通る最低限の実装を書く
4. 「税率を指定した場合」「マイナスの価格を渡した場合」など、テストケースを追加していく
5. 全部グリーンになったら完成

自分なりの解答ができたら、`docs/ANSWERS.md` の解答例と見比べてみてください。
書き方が違っていても、テストで確認している「観点」が近ければ問題ありません。

---

## 🧭 全体のテストを実行する

各Stepを個別に実行するだけでなく、最後は全体を実行して確認しましょう。

```bash
./vendor/bin/phpunit
```

すべて緑(`OK (n tests, n assertions)`)になれば完了です 🎉

---

## 📊 (発展)カバレッジを見てみる

Xdebug または PCOV がインストールされている環境では、以下のコマンドで
「どれだけコードがテストされているか」を確認できます。

```bash
./vendor/bin/phpunit --coverage-text
```

---

## 💡 詰まったときは

- まずエラーメッセージを最後まで読む(何を期待していて、実際は何だったのかが書かれています)
- `docs/ANSWERS.md` を見る
- `tests/CalculatorTest.php`(Step1)の書き方に立ち戻って比較してみる

Happy Testing! 🐘
