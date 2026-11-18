<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>задание 1</h2>
    <form>
        <input name="str1">
    </form>
    <?php
    if(isset($_GET['str1'])){
        $str1 = $_GET['str1'];
        $strp1 = strpos($str1, '(');
        $strp2 = strpos($str1, ')');
        $len = strlen($str1);
        $strps = ($strp2) - ($strp1 - 1);
        echo substr($str1, $strp1, $strps);
    }
    ?>
    <h2>задание 2</h2>
    <form>
        <input name="str2">
    </form>
    <?php
    if(isset($_GET['str2'])) {
        $str2 = $_GET['str2'];
        $str2 = rtrim($str2, "/.");
        $arr = explode(' ', $str2);
        foreach($arr as $nums) {
            echo ",$nums,";
        }
        echo count($arr);
    }
    ?>
</body>
</html>