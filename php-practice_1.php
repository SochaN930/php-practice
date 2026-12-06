<?php
// Q1 変数と文字列
$name = "古市";

echo "私の名前は「" . $name . "」です。";

echo "\n" . "==================" . "\n";

// Q2 四則演算
echo $num = 5 * 4 . "\n";
echo $num / 2;

echo "\n" . "==================" . "\n";
// Q3 日付操作
date_default_timezone_set("Asia/Tokyo");

echo "現在時刻は、" . date("Y年m月d日 H時i分s秒") . "です。";

echo "\n" . "==================" . "\n";

// Q4 条件分岐-1 if文
$device = "mac";

if ($device == "windows") {
    echo "使用OSは、windowsです。";
} else {
    if ($device == "mac") {
        echo "使用OSは、macです。";
    } else {
        echo "どちらでもありません";
    }
}

echo "\n" . "==================" . "\n";

// Q5 条件分岐-2 三項演算子
$age = 19;

$message = ($age >= 18)? "成人です。" : "未成年です。";
echo $message;

echo "\n" . "==================" . "\n";

// Q6 配列
$pref = ["東京都", "神奈川", "埼玉県", "栃木県", "千葉県", "群馬県", "茨城県"];

echo $pref[3] . "と" . $pref[4] . "は関東地方の都道府県です。";

echo "\n" . "==================" . "\n";

// Q7 連想配列-1
$arrayPref = [
    "東京都" => "新宿区", 
    "神奈川県" => "横浜市", 
    "千葉県" => "千葉市", 
    "埼玉県" => "さいたま市", 
    "栃木県" => "宇都宮市", 
    "群馬県" => "前橋市", 
    "茨城県" => "水戸市"
];
echo $arrayPref["東京都"] . "\n";
echo $arrayPref["神奈川県"] . "\n";
echo $arrayPref["千葉県"] . "\n";
echo $arrayPref["埼玉県"] . "\n";
echo $arrayPref["栃木県"] . "\n";
echo $arrayPref["群馬県"] . "\n";
echo $arrayPref["茨城県"] . "\n";

echo "\n" . "==================" . "\n";

// Q8 連想配列-2
$arrayPref = [
    "東京都" => "新宿区",
    "神奈川県" => "横浜市",
    "千葉県" => "千葉市",
    "埼玉県" => "さいたま市",
    "栃木県" => "宇都宮市",
    "群馬県" => "前橋市",
    "茨城県" => "水戸市"
];

if ($arrayPref["埼玉県"] == "さいたま市") {
    echo "埼玉県の県庁所在地は、" . $arrayPref["埼玉県"] . "です。";
}

echo "\n" . "==================" . "\n";

// Q9 連想配列-3
$arrayPref = [
    "東京都" => "新宿区",
    "神奈川県" => "横浜市",
    "千葉県" => "千葉市",
    "埼玉県" => "さいたま市",
    "栃木県" => "宇都宮市",
    "群馬県" => "前橋市",
    "茨城県" => "水戸市"
];

$arrayPref["愛知県"] = "名古屋市";
$arrayPref["大阪府"] = "大阪市";

foreach ($arrayPref as $key => $value) {
    if (
        $key == "東京都" ||
        $key == "神奈川県" ||
        $key == "千葉県" ||
        $key == "埼玉県" ||
        $key == "栃木県" ||
        $key == "群馬県" ||
        $key == "茨城県"
    ) {
        echo $key . "の県庁所在地は、" . $value . "です。\n";
    } else {
        echo $key . "は関東地方ではありません。\n";
    }
}

echo "\n" . "==================" . "\n";

// Q10 関数-1
function hello($name)
{
    echo $name . "さん、こんにちは。" . "\n";
}

hello("金谷");
hello("安藤");

echo "\n" . "==================" . "\n";

// Q11 関数-2
function calcTaxInPrice($price)
{
    return $price * 1.1;
}

$price = 1000;

$taxInPrice = calcTaxInPrice($price);
echo $price . "円の商品の税込価格は" . $taxInPrice . "円です。";

echo "\n" . "==================" . "\n";

// Q12 関数とif文function distinguishNum($num) {
    if ($num % 2 == 1) {
        return $num . "は奇数です" . "\n";    
    } else {
        return $num . "は偶数です" . "\n";
    }
}

echo distinguishNum(11);
echo distinguishNum(24);

echo "\n" . "==================" . "\n";

// Q13 関数とswitch文
function evaluateGrade($grade) 
{
    switch ($grade) {
    case 'A':
    case 'B':
        return "合格です。";
        break;
        
    case 'C':
        return "合格ですが追加課題があります。";
        break;

    case 'D':
        return "不合格です";
        break;
    
    default:
        return "判定不明です。講師に問い合わせてください。";
        break;
    }
}

echo evaluateGrade("A");
echo "\n";
echo evaluateGrade("F");


?>