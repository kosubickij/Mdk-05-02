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
    function num1($a){}
    $arr1 = [1.2, 3.2, 5.6, 1.2, 0, 6.0];
    $t = array_map('num1', $arr1);
    var_dump($t)
    ?>
    <h2>задание 2</h2>
    <?php
    function num2($pro, $a) {
        return $pro * $a;
    }
    echo array_map('num2', $arr1);
    ?>
</body>
</html>