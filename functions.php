<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Functions </title>
</head>
<body>
  <?php 
//q1
$num = 5;
if ($num <= 1) {
    echo "$num is not a prime number";
} else {
    $Prime = true;
    for ($i = 2; $i * $i <= $num; $i++) {
        if ($num % $i == 0) {
            $Prime = false;
            break;
        }
    }
    if ($Prime) echo "$num is a prime number";
    else echo "$num is not a prime number";

}
echo "<br>";
//q2
$string="RAMA";
function reverse($string){
  for($i=strlen($string)-1;$i>=0;$i--){
    echo $string[$i];
  }
  
}
return reverse($string);
//q3
$string1 = "remove";

function check_lower($string1){
    for($i = 0; $i < strlen($string1); $i++){
        if (!ctype_lower($string1[$i])) { // إذا أي حرف ليس صغير
            echo "No, the '$string1' is not all lowercase";
            return; 
        }
    }
    echo "Yes, the '$string1' is all lowercase";
}

check_lower($string1);

?>

</body>
</html>