<?php
echo "最小値を入力してください: ";
$n = (int)trim(fgets(STDIN));

echo "最大値を入力してください: ";
$m = (int)trim(fgets(STDIN));

if($n < $max){
    echo "エラー: 最小値は最大値以下でなければなりません。\n";
    exit;
}

$target = random_int($n,$m);

echo "{$n} から {$m} の範囲で数字を当ててください！\n";

while (true) {
    echo "推測した数を入力してください: ";
    $guess = (int)trim(fgets(STDIN));

    if ($guess < $target) {
        echo "もっと大きいです！\n";
    } elseif ($guess > $target) {
        echo "もっと小さいです！\n";
    } else {
        echo "正解！ 🎉 {$target} でした！\n";
        break;
    }
}
