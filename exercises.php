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
$num=5;
if($num %2==0)
{
  echo"the num is positive";

}
else if($num %2!==0)
echo "the num is negative";
else
  echo"the num is 0";
echo "<br>";
//q2
$fruits=["mango","banana","apple"];
switch ($fruits) {
    case 0:
        echo"the fruit is mango";
        break;

    case 1:
        echo"the fruit is banana";
        break;

    default:
        echo"the fruit is apple";
}
echo"<br>";
//q3
for ($i = 0; $i <= 20; $i++) {
     if($i%2==0)
    echo $i;
}    
//q4
 $movies=["a","b","c","d","e"];
 foreach($movies as $index){
    echo "my favorite movies are $index <br>";
  }
   echo"<br>";
//q5
   for($i=0;$i<=10;$i++){
if($i===5){
  continue;

}
if($i===9){
  break;
  
}
echo $i;
}



?>
</body>
</html>