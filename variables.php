<?php
$name = "Ubair";
$age = 21;
$isStudent = true;

echo "<h2>PHP Variables</h2>";
echo "Name: $name<br>";
echo "Age: $age<br>";
echo "Student: " . ($isStudent ? "Yes" : "No") . "<br>";
echo "Next year I will be " . ($age + 1) . " years old.<br>";
var_dump($name, $age, $isStudent);
?>
