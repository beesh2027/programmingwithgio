<?php
/*
|--------------------------------------------------------------------------
| PHP SWITCH STATEMENTS — EXPLANATION AND EXAMPLES
|--------------------------------------------------------------------------
|
| A switch statement is useful when you want to compare one expression
| against several possible values.
|
| It can be easier to read than writing many if / elseif / else statements.
|
| BASIC SYNTAX:
|
| switch ($value) {
|     case value1:
|         // Code runs when $value matches value1.
|         break;
|
|     case value2:
|         // Code runs when $value matches value2.
|         break;
|
|     default:
|         // Code runs when no case matches.
| }
|
| IMPORTANT:
| 1. "case" defines a value to compare against.
| 2. "break" exits the switch statement. Without it, PHP continues into
|    the next case (this is called fall-through).
| 3. "default" is optional. It runs when no case matches.
| 4. PHP switch comparisons use loose comparison (similar to ==), not
|    strict comparison (===). Be careful when comparing different types.
|
*/

echo "========================================\n";
echo "EXAMPLE 1: Choosing a day of the week\n";
echo "========================================\n\n";

// The value we want to check.
$day = "Monday";

switch ($day) {
    case "Monday":
        echo "It is the beginning of the work week.\n";
        break; // Stop here; do not check or run the next case.

    case "Friday":
        echo "The weekend is almost here!\n";
        break;

    case "Saturday":
    case "Sunday":
        // Both cases share the same code.
        echo "Enjoy your weekend!\n";
        break;

    default:
        // Runs if none of the cases above match.
        echo "It is a regular weekday.\n";
        break;
}

echo "\n========================================\n";
echo "EXAMPLE 2: A simple grading system\n";
echo "========================================\n\n";

$grade = "B";

switch ($grade) {
    case "A":
        echo "Excellent work!\n";
        break;

    case "B":
        echo "Very good!\n";
        break;

    case "C":
        echo "Good, but there is room to improve.\n";
        break;

    case "D":
        echo "You passed, but you should study more.\n";
        break;

    case "F":
        echo "Unfortunately, you failed.\n";
        break;

    default:
        echo "Invalid grade. Please enter A, B, C, D, or F.\n";
        break;
}

echo "\n========================================\n";
echo "EXAMPLE 3: Checking a number\n";
echo "========================================\n\n";

$number = 2;

switch ($number) {
    case 1:
        echo "The number is one.\n";
        break;

    case 2:
        echo "The number is two.\n";
        break;

    case 3:
        echo "The number is three.\n";
        break;

    default:
        echo "The number is not 1, 2, or 3.\n";
        break;
}

echo "\n========================================\n";
echo "EXAMPLE 4: Multiple cases with the same result\n";
echo "========================================\n\n";

$month = "January";

switch ($month) {
    case "December":
    case "January":
    case "February":
        // Any of these three cases runs this same block.
        echo "$month is in winter (Northern Hemisphere).\n";
        break;

    case "March":
    case "April":
    case "May":
        echo "$month is in spring (Northern Hemisphere).\n";
        break;

    case "June":
    case "July":
    case "August":
        echo "$month is in summer (Northern Hemisphere).\n";
        break;

    case "September":
    case "October":
    case "November":
        echo "$month is in autumn (Northern Hemisphere).\n";
        break;

    default:
        echo "That is not a valid month name.\n";
        break;
}

echo "\n========================================\n";
echo "EXAMPLE 5: What happens when you forget break?\n";
echo "========================================\n\n";

$color = "red";

switch ($color) {
    case "red":
        echo "Red was matched.\n";
    // There is intentionally no break here.
    // PHP continues into the next case's code.

    case "blue":
        echo "This line also runs because there was no break.\n";
        break;

    case "green":
        echo "Green was matched.\n";
        break;

    default:
        echo "Another color.\n";
        break;
}

/*
|--------------------------------------------------------------------------
| EXAMPLE 6: switch versus if / elseif / else
|--------------------------------------------------------------------------
|
| These two approaches can solve the same kind of problem.
| Use whichever makes your code clearer.
*/

echo "\n========================================\n";
echo "EXAMPLE 6: The same check using if / elseif / else\n";
echo "========================================\n\n";

$status = "approved";

if ($status == "pending") {
    echo "Your request is still being reviewed.\n";
} elseif ($status == "approved") {
    echo "Your request has been approved.\n";
} elseif ($status == "rejected") {
    echo "Your request has been rejected.\n";
} else {
    echo "Unknown request status.\n";
}

/*
|--------------------------------------------------------------------------
| QUICK SUMMARY
|--------------------------------------------------------------------------
|
| switch ($variable)  Starts the switch and checks the variable.
| case "value":       Defines a value to match.
| break;              Exits the switch so the next case does not run.
| default:            Runs when no case matches.
|
| Remember:
| - Use switch when checking one expression against several fixed values.
| - Use break after a case unless you intentionally want fall-through.
| - Use default to handle unexpected values.
| - switch uses loose comparisons. If you need strict type checking,
|   consider using if / elseif with ===, or another suitable approach.
|
*/
?>