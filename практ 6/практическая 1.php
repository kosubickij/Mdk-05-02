<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>задание 1</h2>
    <?php
    $arr1 = [1.2, 3.2, 5.6, 1.2, 0, 6.0];
    $t = array_search(0, $arr1);
    if ($t !== false) {
        $res = array_slice($arr1, 0, $t + 1);
        print_r($res);
    } else {
        echo "ноля нету";
    }
    ?>
    <h2>задание 2</h2>
    <?php
    function num2($pro, $a) {
        return $pro * $a;
    }
    $arr2 = [2, 3, 4];
    echo array_reduce($arr2, 'num2', 1);
    ?>
    <h2>задание 3</h2>
    <?php
    $arr3 = [5, -2, 9, 1, -7, 4];
    $min = array_search(min($arr3), $arr3);
    $max = array_search(max($arr3), $arr3);
    $t = $arr3[$min];
    $arr3[$min] = $arr3[$max];
    $arr3[$max] = $t;
    print_r($arr3);
    ?>
    <h2>задание 4</h2>
    <?php
    $arr4 = [5, 0, 3, 0, 4, 3, 5, 0];
    $res = array_keys($arr4, 0);
    print_r($res);
    ?>
    <h2>задание 5</h2>
    <?php
    $arr5 = [5, 0, 3, 0, 4, 3, 5, 0];
    $arr5 = array_values(array_diff($arr5, [0]));
    print_r($arr5);
    ?>
    <h2>задание 6</h2>
    <?php
    $arr6 = [5 => 'a', 2 => 'b', 9 => 'c', 1 => 'd'];
    $arr6 = array_values($arr6);
    print_r($arr6);
    ?>
    <h2>задание 7</h2>
    <?php
    $arr7 = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
    function protsentofarr($a) {
        if ($a % 2 == 0) {
            return 1;
        } else {
            return 0;
        }
    }
    $arrsub = array_map('protsentofarr', $arr7);
    $arrsub = array_sum($arrsub);
    echo $arrsub / count($arr7) * 100 . '%';
    ?>
    <h2>задание 8</h2>
    <?php
    function isPrime(int $number, int $divisor = 2): bool
    {
        if ($number < 2) {
            return false;
        }
        if ($divisor * $divisor > $number) {
            return true;
        }
        if ($number % $divisor === 0) {
            return false;
        }

        return isPrime($number, $divisor + 1);
    }
    $arr8 = [1.5, 2.2, 3.14, 4.1, 5.5, 6.6];
    $primeElements = array_filter($arr8, fn($key) => isPrime($key), ARRAY_FILTER_USE_KEY);
    $sum = array_sum($primeElements);
    echo $sum;
    ?>
</body>
</html>