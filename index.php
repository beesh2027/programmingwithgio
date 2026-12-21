<?php
/* Arrays */

$programmingLanguages = ["PHP","Java","Python"]; // Array

echo $programmingLanguages[0]; // prints array ay location 0
echo "<br />"; // Break Line
var_dump(isset($programmingLanguages[3])); // Vardump shows data type

echo '<pre>'; // add preformated text paragraph
print_r($programmingLanguages); // print array
echo '</pre>';

echo count($programmingLanguages); // print count

//$programmingLanguages[]="C++"; // add single value to array
array_push($programmingLanguages, "C++", "C","GO"); // array push function
echo '<pre>';
print_r($programmingLanguages); // print array after vales are added
echo '</pre>';

echo count($programmingLanguages); // print new array count


// array with assigned indecies
$plVersions = [
    'php'=>'8.0',
    'python'=>'3.9'
];
$newLang="go";
$plVersions[$newLang]="1.15";
echo '<pre>';
print_r($plVersions);
echo '</pre>';

?>

