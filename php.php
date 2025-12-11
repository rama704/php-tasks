<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
<?php 
//test
$name="Rama mohammad";
echo "welcome to my website ,$name";
$age=23;
$country="Amman";
echo"$name,$age,$country";
print_r("$name, $age, $country");
define("NAME", "Rama");
echo NAME;
const name="rama";
echo name ,"<br>";
$number=20;
if($number >18 && $number<60)
  echo "$number";
else
  echo "failed","<br>";
$user="user";
$admin=false;
$editor=false;

if($admin || !$editor)
  echo $admin;
else($editor ||  !$admin);
echo $editor;
$user=[];
$user=[
  "name"=>"rama",
  "age"=>23
];
echo $user["name"];
echo $user["age"];

$books = [
    [ "Rama", "23"],
    ["Ali",  "25"]
];
echo $books[0][0];
echo $books[1][1];
$full_name="Rama mohammad barakat masarweh";
echo strlen($full_name);
$full_name = strpos($full_name, "m");
echo $full_name;
echo substr($full_name, 0,4);
echo strtoupper($full_name);

$user=[
["Salary or Mr.A is","1000$"],
["Salary or Mr.B is","1200$"],
["Salary or Mr.C is","1400$"]
];



echo "<table border='1'>";
echo "<tr>
        <th>Variable</th>
        <th>Value</th>
      </tr>";
foreach ($user as $row) {
    echo "<tr>
            <td>{$row[0]}</td>
            <td>{$row[1]}</td>
          </tr>";
}
echo "</table>";


$filename = "php.php";
$last_modified = filemtime($filename);
$formatted_date = date("l, jS F, Y, h:ia", $last_modified);
echo "Last modified " . $formatted_date ,"<br>";

$lines=file($filename);
echo count($lines);

//q1
$colors=[];
$colors=[
"red","green","white"
];
echo $p="The memory of that scene for me is like a frame of film forever frozen at that moment: the $colors[0] carpet, the $colors[1]   lawn, the $colors[2]  house, the leaden sky. The new president and his first lady. - Richard M. Nixon";
//q2
echo "<ul>";
echo "<li> $colors[0]</li>";
echo "<li> $colors[1]</li>";
echo "<li> $colors[2]</li>";
"</ul>";
//q3
$cities= array( 
  "Italy"=>"Rome",
   "Luxembourg"=>"Luxembourg",
    "Belgium"=> "Brussels", "Denmark"=>"Copenhagen",
     "Finland"=>"Helsinki", 
     );
     
foreach($cities as $row => $capital){
    echo "The Capital of {$row} is {$capital}<br>";}
    //q4
    $colors = array (
  4 => "white",
   6 => 'green',
    11=> 'red');
    echo $colors[4];
    echo"<br>";

//q5
$arr = [1, 2, 3, 4];
$new_item=$arr[3];
$arr[3]="$";
$arr[4]=$new_item;
print_r($arr);
echo "<br>";
//q6
$array_fruites=[ "d"=>"lemon",
"a"=>"orange",
"b"=>"banana",
"c"=>"apple"];

asort($array_fruites); // ASC by value
print_r($array_fruites);
echo"<br>";
//q7
$sum=0;
$avg=0;
 $grades=[ 78, 60, 62, 68, 71, 68, 73, 85, 66, 64, 76, 63, 75, 76, 73, 68, 62, 73, 72, 65, 74, 62, 62, 65, 64, 68, 73, 75, 79, 73];
for($i=0;count($grades)>$i;$i++){
$sum+=$grades[$i];
}
$avg = $sum / count($grades);
echo "the sum of grades are $sum","<br>";
echo "the average of grades are $avg","<br>";
sort($grades);
$lowestGrades = [$grades[0], $grades[1], $grades[2]];
$highestGrades = [$grades[count($grades)-3], $grades[count($grades)-2], $grades[count($grades)-1]];
echo "Lowest 3 grades: " . implode(", ", $lowestGrades) . "<br>";
echo "Highest 3 grades: " . implode(", ", $highestGrades);
echo"<br>";
//q8
$array1 = array("color" => "red", 2, 4);
$array2 = array("a", "b", "color" => "green", "shape" => "trapezoid", 4);

$array3 = array_merge($array1, $array2);

print_r($array3);
//q10
function toUpperCaseArray($arr) {
    return array_map('strtoupper', $arr);
}
$colors = array("red", "blue", "white", "yellow");
$result = toUpperCaseArray($colors);
print_r($result);
//q11
$numbers = [];
for ($i = 200; $i <= 250; $i++) {
    if ($i % 4 == 0) {
        $numbers[] = $i;
    }
}
echo implode(",", $numbers);
//q12
$words = array("abcd", "abc", "de", "hjjj", "g", "wer");

$shortest = strlen($words[0]);
$longest = strlen($words[0]);

foreach ($words as $word) {
    $len = strlen($word);

    if ($len < $shortest) {
        $shortest = $len;
    }

    if ($len > $longest) {
        $longest = $len;
    }
}

echo "The shortest array length is $shortest. ";
echo "The longest array length is $longest.";
//q13
$min = 11;
$max = 20;
$numbers = range($min, $max);
shuffle($numbers);
echo implode(" ", array_slice($numbers, 0, 10));
//q14
$array1 = array(2, 0, 10, 12, 6);
$filtered = array_filter($array1, function($value) {
    return $value != 0;
});




?>
</body>
</html>