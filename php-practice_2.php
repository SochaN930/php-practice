<?php
// Q1 tic-tac問題
for ($i = 1; $i <= 100; $i++) {
    if ($i % 4 != 0 && $i % 5 != 0) {
        echo $i . "\n";
    } else if ($i % 4 == 0 && $i % 5 == 0) {
        echo "tic-tac" . "\n";
    } else if ($i % 5 == 0) {
        echo "tac" . "\n";
    } else if ($i % 4 == 0){
        echo "tic" . "\n";
    }
}

echo "\n" . "==================" . "\n";

// Q2 多次元連想配列
// 問題１
$personalInfos = [
    [
        'name' => 'Aさん',
        'mail' => 'aaa@mail.com',
        'tel'  => '09011112222'
    ],
    [
        'name' => 'Bさん',
        'mail' => 'bbb@mail.com',
        'tel'  => '08033334444'
    ],
    [
        'name' => 'Cさん',
        'mail' => 'ccc@mail.com',
        'tel'  => '09055556666'
    ],
];

echo $personalInfos[1]['name'] . "の電話番号は" . $personalInfos[1]['tel'] . "です。";

echo "\n" . "==================" . "\n";

// 問題２
$personalInfos = [
    [
        'name' => 'Aさん',
        'mail' => 'aaa@mail.com',
        'tel'  => '09011112222'
    ],
    [
        'name' => 'Bさん',
        'mail' => 'bbb@mail.com',
        'tel'  => '08033334444'
    ],
    [
        'name' => 'Cさん',
        'mail' => 'ccc@mail.com',
        'tel'  => '09055556666'
    ],
];

foreach ($personalInfos as $key => $value) {
    echo $key + 1 . '番目の' . $personalInfos[$key]['name'] . 'のメールアドレスは' . $personalInfos[$key]['mail'] .'で、電話番号は' . $personalInfos[$key]['tel'] . 'です。' . "\n";
}

echo "\n" . "==================" . "\n";

// 問題３
$personalInfos = [
    [
        'name' => 'Aさん',
        'mail' => 'aaa@mail.com',
        'tel'  => '09011112222'
    ],
    [
        'name' => 'Bさん',
        'mail' => 'bbb@mail.com',
        'tel'  => '08033334444'
    ],
    [
        'name' => 'Cさん',
        'mail' => 'ccc@mail.com',
        'tel'  => '09055556666'
    ],
];

$ageList = [25, 30, 18];

foreach ($personalInfos as $key => $value) {
    $personalInfos[$key]['age'] = $ageList[$key];
}

var_dump($personalInfos);

echo "\n" . "==================" . "\n";

// Q3 オブジェクト-1
class Student
{
    public $studentId;
    public $studentName;

    public function __construct($id, $name)
    {
        $this->studentId = $id;
        $this->studentName = $name;
    }

    public function attend()
    {
        echo '授業に出席しました。';
    }
    
    public function introduce()
    {
        echo '学籍番号' . $this->studentId . '番の生徒は' . $this->studentName . 'です。';
    }
}

$yamada = new Student(120, '山田');

$yamada->introduce();

echo "\n" . "==================" . "\n";

// Q4 オブジェクト-2
class Student
{
    public $studentId;
    public $studentName;

    public function __construct($id, $name)
    {
        $this->studentId = $id;
        $this->studentName = $name;
    }

    public function attend($subject)
    {
        echo $this->studentName . 'は' . $subject . 'の授業に参加しました。学籍番号：' . $this->studentId;
    }
    
    public function introduce()
    {
        echo '学籍番号' . $this->studentId . '番の生徒は' . $this->studentName . 'です。';
    }
}

$yamada = new Student(120, '山田');

//$yamada->introduce();
$yamada->attend('PHP');

echo "\n" . "==================" . "\n";

// Q5 定義済みクラス
// 問題１
$date = new DateTime();

$date->modify('-1 month');

echo $date->format('Y-m-d');

echo "\n" . "==================" . "\n";

//　問題２
$today = new DateTime();

$birthday = new DateTime('1992-04-25');

$interval = $birthday->diff($today);

echo 'あの日から' . $interval->days . '日経過しました。';

?>