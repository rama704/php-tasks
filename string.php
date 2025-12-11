<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  <?php
  //q1
echo strtoupper("rama mohammad masarweh");
echo strtolower("QOSSAI MASARWEH");
echo ucfirst("rama");
echo ucwords("ruba my best frriend");
//q2

$time = "085119";
$hours = substr($time, 0, 2);
$minutes = substr($time, 2, 2);
$seconds = substr($time, 4, 2);
$date_format = $hours . ":" . $minutes . ":" . $seconds;
echo $date_format;
//q3
$p="I am a full stack developer at orange coding academy";
$key_word="orange";
// تحويل النص إلى مصفوفة باستخدام المسافة
$array = explode(" ", $p);
for($i=0;$i<count($array);$i++){
  if($array[$i]==$key_word)
  print_r("Word found");
};
//q4
$file="www.orange.com/index.php";
echo basename($file);
//q5
$email="rama33@gmail.com";
$array = explode("@", $email);
print_r($array[0]);
echo"<br>";
//q6
$email1 = "rama33@gmail.com";
$lastThreeChars = substr($email1, -3);
echo $lastThreeChars;
//q7
$randstring="1234567890ABCDEFGHIJKLMNOPQRSTUVWXYZabcefghijklmnopqrstuvwxyz";
$shuffled = str_shuffle($randstring); 
$password = substr($shuffled, 0, 8);
echo $password;
//q8
$r="Mutah University";
$new_r="MU";
$arr=explode(" ",$r);
$arr[0]=$new_r;
$result=implode(" ",$arr);
echo $result;
//q9
$string1="dragonball";
$string2="dragosball";
for($i=0;strlen($string1)-1>$i;$i++){
  if($string1[$i]!==$string2[$i]){
    echo "First difference between two strings at position is $i = $string1[$i] vs $string2[$i]";
  }
}
//q10
$string = "Twinkle, twinkle, little star.";
$array = explode(",", $string);
var_dump($array);
//q11
$char = "a";
if ($char == "z") {
    echo "a";
} else {
    echo ++$char;
}
//q12
$string = "The brown fox";
//str_replace(search, replace, subject)
$result = str_replace("The", "the quick", $string);
echo $result;
//q13
$array = [0, 1, 2, 0, 3, 0, 4];
$result = array_filter($array);
print_r($result);
//q14
$sentence="The quick brown fox jumps over the lazy dog";
$new_sentence=explode(" ",$sentence);
for($i=0;$i< count($new_sentence);$i++){
  if($new_sentence[$i]=="fox")
    unset($new_sentence[$i]);
}
$result=implode(" ",$new_sentence);
echo $result;
//q15
$string1 = "The quick brown fox jumps over the lazy dog---";
$result = str_replace("---", "", $string1);
echo $result;
//q16
$str = '\"\1+2/3*2:2-3/4*3';
$result = preg_replace('/[^0-9]/', ' ', $str);
$result = preg_replace('/\s+/', ' ', $result);
echo trim($result);
//q17
$string3 = "The quick brown fox jumps over the lazy dog";
$new_string3 = explode(" ", $string3);
$result = $new_string3[0] . " " . $new_string3[1] . " " . $new_string3[2] . " " . $new_string3[3];
echo $result;
//q18
$num = "2,543.12";
$result = str_replace(",", "", $num);
echo $result;
//q19
$letters = range('a', 'z'); 
echo implode(" ", $letters);





?>
</body>
</html>