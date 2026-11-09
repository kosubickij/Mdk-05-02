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
    if (isset($_GET['str1'])) {
        $str = $_GET['str1'];
        echo "cтрока - $str <br>";
        $res = "";
        $in = false;
        $len = strlen($str);
        for ($i = 0; $i < $len; $i++) {
            if ($str[$i] === ')') {
                $in = false;
            }
            if ($in) {
                $res .= $str[$i];
            }
            if ($str[$i] === '(') {
                $in = true;
            }
        }
        echo $res;
    }
    ?>
    <h2>задание 2</h2>
    <form>
        <input name="str2">
    </form>
    <?php
    if (isset($_GET['str2'])) {
        $str = $_GET['str2'];
        $len = strlen($str);
        $res = 1;
        for ($i = 0; $i < $len; $i++) {
            if ($str[$i] == ' ') {
                $res += 1;
            }
        }
        echo "$str";
        echo "$res";
    }
    ?>
    <h2>задание 3</h2>
    <form> 
        <input name="str3"> 
    </form> 
    <?php 
    if (isset($_GET['str3'])) { 
        $str = trim($_GET['str3']); 
        $len = strlen($str); 
        $words = [];
        $current_word = "";
        for ($i = 0; $i < $len; $i++) { 
            if ($str[$i] != ' ') { 
                $current_word .= $str[$i];
            } else {
                if ($current_word !== "") {
                    $words[] = $current_word;
                    $current_word = "";
                }
            }
        } 
        if ($current_word !== "") {
            $words[] = $current_word;
        }
        foreach ($words as $word) {
            $word_len = strlen($word);
            if ($word_len > 0) {
                $first_letter = $word[0];
                $last_letter = $word[$word_len - 1];
                if ($first_letter == $last_letter) {
                    echo $word . " ";
                }
            }
        }
    } 
    ?>
    <h2>ЗАДАНИЕ 4</h2>
    <form>
        <input name="str4">
    </form>
    <?php
    if (isset($_GET['str4'])) {
        $of = [];
    }

    ?>
</body>
</html>