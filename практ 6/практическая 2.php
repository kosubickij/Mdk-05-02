<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <H2>задание 1</H2>
    <?php
    $arr1 = [1, 3, 2, 45, 4, 6, 324];
    $res = array_filter($arr1, function ($item1) {if ($item1 % 2 == 0) {return $item1;}});
    print_r($res);
    ?>
    <h2>задание 2</h2>
    <?php
    $arr2 = [1, 3, 4, 2, 5, 3, 32];
    $res = array_map(function ($item2) {return $item2 ** 2;}, $arr2);
    print_r($res);
    ?>
    <h2>задание 3</h2>
    <?php
    $arr3 = [3, 5, 4, 2, 6, 5];
    $res1 = array_reduce($arr3, function ($item31, $item32) {return $item31 + $item32;});
    $res1 = $res1 / count($arr3);
    $res2 = array_reduce($arr3, function ($item33, $item34) {return $item33 + $item34;});
    $res2 = pow($res2, 1 / count($arr3));
    echo "$res1 <br> $res2";
    ?>
</body>
</html>