<?php

/*Match Expressions*/

$grade = "A";

$message = match ($grade) {
    "A" => "Excellent!",
    "B" => "Very good!",
    "C" => "Good!",
    "D" => "You passed.",
    "F" => "You failed.",
    default => "Invalid grade."
};

echo $message;

$number = 5;

$result = match ($number) {
    1, 2, 3 => "Small number",
    4, 5, 6 => "Medium number",
    7, 8, 9 => "Large number",
    default => "Number outside the range"
};

echo $result;


function getSeason($month) {

    return match ($month) {
        12, 1, 2 => "Winter",
        3, 4, 5 => "Spring",
        6, 7, 8 => "Summer",
        9, 10, 11 => "Autumn",
        default => "Invalid month"
    };

}

echo getSeason(7);

$number = 10;

$result = match ($number) {
    1 => "One",
    2 => "Two",
    3 => "Three"
};

echo $result;
?>