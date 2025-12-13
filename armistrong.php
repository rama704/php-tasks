<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <?php


//function q6
$num = 153; 
$originalNum = $num;
$sum = 0;
$power = strlen((string)$num);

while ($num > 0) {
    $digit = $num % 10;          // آخر رقم
    $sum += pow($digit, $power); // نجمع القوى
    $num = (int)($num / 10);     // نحذف آخر رقم
}

// التحقق
if ($sum == $originalNum) {
    echo "$originalNum is an Armstrong number";
} else {
    echo "$originalNum is not an Armstrong number";
}

?>
<?php

//q4
$x = 10;
$y = 12;

function swap($x, $y){
    $r = $x;
    $x = $y;
    $y = $r;
    echo "x= $x and y= $y"; }

swap($x, $y);

?>


<?php
function checkPalindrome($str) {

    // نحول النص لحروف صغيرة
    $str = strtolower($str);

    // نحذف كل شيء غير الحروف
    $str = preg_replace("/[^a-z]/", "", $str);

    // نقلب النص
    $reversed = strrev($str);

    // نتحقق
    if ($str === $reversed) {
        echo "Yes it is a palindrome";
    } else {
        echo "No it is not a palindrome";
    }
}

// تجربة
checkPalindrome("Eva, can I see bees in a cave?");
?>

<?php
function removeDuplicates($array) {
    return array_values(array_unique($array));
}

$array1 = array(2, 4, 7, 4, 8, 4);
print_r(removeDuplicates($array1));
?>



</body>
</html>