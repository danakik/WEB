<?php

echo "Hello, World!<br>";


$string = "Текст";
$int = 10;
$float = 3.14;
$bool = true;

echo "$string <br>";
echo "$int <br>";
echo "$float <br>";
echo "$bool <br>";

var_dump($string);
var_dump($int);
var_dump($float);
var_dump($bool);


$a = "Hi";
$b = "world";
echo "<br>" . $a . " " . $b;


$num = 7;
if ($num % 2 == 0) {
    echo "<br>парне";
} else {
    echo "<br>Непарне";
}


echo "<br>";
for ($i = 1; $i <= 10; $i++) {
    echo $i . " ";
}

echo "<br>";
$i = 10;
while ($i >= 1) {
    echo $i . " ";
    $i--;
}


$student = [
    "name" => "Ivan",
    "surname" => "Ivanov",
    "age" => 20,
    "spec" => "IT"
];

foreach ($student as $key => $value) {
    echo "<br>$key: $value";
}

$student["avg"] = 90;
echo "<br>";
foreach ($student as $key => $value) {
    echo "<br>$key: $value";
}

?>