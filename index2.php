<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PHP Exercise 2</title>
</head>
<body>

<?php 
//1.
$name = "Sibongile";
$age = 20;
$favoriteColor = "Pink";
$favoriteHobby = "Dancing";

echo "Hi, I'm $name. I'm $age years old, my favorite color is $favoriteColor, and I love $favoriteHobby.";

//2. 
$weight = 65; // kilograms
$height = 1.70; // meters

$bmi = $weight / ($height * $height);

if ($bmi < 18.5) {
    $status = "Underweight";
} elseif ($bmi < 25) {
    $status = "Normal weight";
} elseif ($bmi < 30) {
    $status = "Overweight";
} else {
    $status = "Obese";
}

echo "Your BMI is: " . round($bmi, 1) . " ($status).";

//3.
$globalVar = "I am a global variable.";

function testScope() {
    global $globalVar;

    echo "Before change: " . $globalVar . "<br>";

    $globalVar = "The global variable has been changed.";

    $localVar = "I am a local variable.";
    echo $localVar . "<br>";
}

testScope();

echo "After function: " . $globalVar;

//4.
$floatNumber = 45.89;
$integerNumber = intval($floatNumber);

echo "Original float value: " . $floatNumber . "<br>";
echo "Converted integer value: " . $integerNumber;

//5.
$integer = 100;
$float = 15.75;
$string = "Hello PHP";
$array = array("Apple", "Banana", "Orange");

echo "Integer type: " . gettype($integer) . "<br>";
echo "Float type: " . gettype($float) . "<br>";
echo "String type: " . gettype($string) . "<br>";
echo "Array type: " . gettype($array);

?>  
</body>
</html>