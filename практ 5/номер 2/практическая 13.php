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
        $arr = explode(' ', trim(rtrim($str2, "/.")));
        echo count($arr);
    }
    ?>
    <h2>задание 3</h2>
    <form>
        <input name="str3">
    </form>
    <?php
    if(isset($_GET['str3'])) {
        $str3 = $_GET['str3'];
        $arr = explode(' ', trim(rtrim($str3, "/.")));
        if ($arr[0][strlen($arr[0]) - 1] == $arr[0][0]){
            echo "$arr[0] <br>";
            array_shift($arr);
        }if ($arr[0][strlen($arr[0]) - 1] == $arr[0][0]){
            echo "$arr[0] <br>";
            array_shift($arr);
        }if ($arr[0][strlen($arr[0]) - 1] == $arr[0][0]){
            echo "$arr[0] <br>";
            array_shift($arr);
        }if ($arr[0][strlen($arr[0]) - 1] == $arr[0][0]){
            echo "$arr[0] <br>";
            array_shift($arr);
        }if ($arr[0][strlen($arr[0]) - 1] == $arr[0][0]){
            echo "$arr[0] <br>";
            array_shift($arr);
        }
    }
    ?>
    <h2>задание 4</h2>
    <form>
        <input name="str4">
    </form>
    <?php
    if(isset($_GET['str4'])) {
        $str4 = $_GET['str4'];
        $count = count_chars($str4, 3);
        echo strlen($count);
    }
    ?>
    <h2>задание 5</h2>
    <form>
        <input name="str5">
    </form>
    <?php
    if(isset($_GET['str5'])) {
        $str5 = $_GET['str5'];
        $r = substr_count($str5, 'r');
        $t = substr_count($str5, 't');
        $k = substr_count($str5, 'k');
        echo "r = $r, k = $k, t = $t";
    }
    ?>
    <h2>задание 6</h2>
    <form>
        <input name="str6">
    </form>
    <?php
    if(isset($_GET['str6'])) {
        $str6 = $_GET['str6'];
        $str6 = explode(' ', trim(rtrim($str6, "/.")));
        $arr = array_map('strlen', $str6);
        $min = min($arr);
        $max = max($arr);
        echo "max = $max, min = $min";
    }
    ?>
    <h2>задание 7</h2>
    <form>
        <input name="str7">
    </form>
    <?php
    if(isset($_GET['str7'])) {
        $str7 = $_GET['str7'];
        $t = rtrim($str7, 'zxcvbnmlkjoupiyhtgrfedwsqZXSCDVFBGNHMJKLOUPIYTREWQ');
        $arr = explode(' ', $t);
        
        var_dump($arr);
    }
    ?>
</body>
</html>