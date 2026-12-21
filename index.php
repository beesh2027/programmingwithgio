<?php
/*
|--------------------------------------------------------------------------
| PHP LOOPS - EXAMPLES, COMMENTS, AND PRACTICE
|--------------------------------------------------------------------------
| This file demonstrates:
|   1. while
|   2. do...while
|   3. for
|   4. foreach (indexed and associative arrays)
|   5. break
|   6. continue
|
| It also includes six practice exercises with example solutions.
|
| Run from a terminal:
|   php php_loops_examples.php
|--------------------------------------------------------------------------
*/


// ============================================================
// 1. WHILE LOOP
// ============================================================
// A while loop repeats its code as long as its condition is true.
// PHP checks the condition BEFORE each iteration.

echo "1. WHILE LOOP\n";

$i = 1;

while ($i <= 5) {
    echo $i . "\n";

    // Increase $i by 1 so the loop eventually ends.
    $i++;
}

// Output:
// 1
// 2
// 3
// 4
// 5


// ============================================================
// 2. DO...WHILE LOOP
// ============================================================
// A do...while loop checks its condition AFTER executing the code.
// Its code therefore executes at least once, even if the condition
// is false at the beginning.

echo "\n2. DO...WHILE LOOP\n";

$i = 1;

do {
    echo $i . "\n";
    $i++;
} while ($i <= 5);

// Output:
// 1
// 2
// 3
// 4
// 5


// Example: The condition is false, but the code still runs once.
echo "\nDO...WHILE WHEN THE CONDITION IS FALSE\n";

$i = 10;

do {
    echo "Hello World!\n";
} while ($i < 5);

// Output:
// Hello World!


// ============================================================
// 3. FOR LOOP
// ============================================================
// A for loop is useful when you know how many times to repeat.
// It has three expressions:
//   Initialization: sets the starting value.
//   Condition:      decides whether the loop continues.
//   Increment:      updates the value after each iteration.

echo "\n3. FOR LOOP: COUNTING UP\n";

for ($i = 1; $i <= 5; $i++) {
    echo $i . "\n";
}

// Output:
// 1
// 2
// 3
// 4
// 5


// Example: Count backwards using $i--.
echo "\nFOR LOOP: COUNTING BACKWARDS\n";

for ($i = 10; $i >= 1; $i--) {
    echo $i . "\n";
}

// Output:
// 10
// 9
// 8
// 7
// 6
// 5
// 4
// 3
// 2
// 1


// ============================================================
// 4. FOREACH LOOP
// ============================================================
// A foreach loop is designed to iterate through arrays.
// On each iteration, the loop variable receives the next element.

echo "\n4. FOREACH LOOP: INDEXED ARRAY\n";

$games = [
    "God of War",
    "Uncharted",
    "Spider-Man",
    "The Last of Us"
];

foreach ($games as $game) {
    echo $game . "\n";
}

// Output:
// God of War
// Uncharted
// Spider-Man
// The Last of Us


// Example: Iterate through an associative array.
// $key receives the array key.
// $value receives the value associated with that key.

echo "\nFOREACH LOOP: ASSOCIATIVE ARRAY\n";

$person = [
    "name" => "Omar",
    "age" => 30,
    "country" => "Egypt"
];

foreach ($person as $key => $value) {
    echo $key . ": " . $value . "\n";
}

// Output:
// name: Omar
// age: 30
// country: Egypt


// ============================================================
// 5. BREAK
// ============================================================
// break immediately terminates the entire loop.

echo "\n5. BREAK EXAMPLE\n";

for ($i = 1; $i <= 10; $i++) {

    // Stop the loop when $i reaches 5.
    if ($i == 5) {
        break;
    }

    echo $i . "\n";
}

// Output:
// 1
// 2
// 3
// 4


// ============================================================
// 6. CONTINUE
// ============================================================
// continue skips the rest of the current iteration and moves
// to the next iteration.

echo "\n6. CONTINUE EXAMPLE\n";

for ($i = 1; $i <= 5; $i++) {

    // Skip this iteration when $i equals 3.
    if ($i == 3) {
        continue;
    }

    echo $i . "\n";
}

// Output:
// 1
// 2
// 4
// 5


// ============================================================
// 7. PRACTICE EXERCISES
// ============================================================
// Try writing each solution yourself before looking at the
// example solution immediately below it.


// ------------------------------------------------------------
// Exercise 1: Print numbers from 1 to 100 using a for loop.
// ------------------------------------------------------------

echo "\nEXERCISE 1: NUMBERS FROM 1 TO 100\n";

for ($i = 1; $i <= 100; $i++) {
    echo $i . " ";
}
echo "\n";

// Expected result: 1 2 3 ... 98 99 100


// ------------------------------------------------------------
// Exercise 2: Print even numbers between 1 and 50 using while.
// ------------------------------------------------------------

echo "\nEXERCISE 2: EVEN NUMBERS FROM 1 TO 50\n";

$i = 1;

while ($i <= 50) {
    if ($i % 2 == 0) {
        echo $i . " ";
    }

    $i++;
}
echo "\n";

// The modulus operator (%) returns the remainder.
// An even number divided by 2 has a remainder of 0.
// Expected result: 2 4 6 ... 48 50


// ------------------------------------------------------------
// Exercise 3: Print "Hello PHP" five times using do...while.
// ------------------------------------------------------------

echo "\nEXERCISE 3: HELLO PHP FIVE TIMES\n";

$i = 1;

do {
    echo "Hello PHP\n";
    $i++;
} while ($i <= 5);

// Expected result: "Hello PHP" printed five times.


// ------------------------------------------------------------
// Exercise 4: Create an array of five games and print each game.
// ------------------------------------------------------------

echo "\nEXERCISE 4: PRINT FIVE VIDEO GAME NAMES\n";

$games = [
    "God of War",
    "Uncharted",
    "Spider-Man",
    "The Last of Us",
    "Gran Turismo"
];

foreach ($games as $game) {
    echo $game . "\n";
}


// ------------------------------------------------------------
// Exercise 5: Print numbers from 1 to 20, but skip number 10.
// Use continue to skip the current iteration.
// ------------------------------------------------------------

echo "\nEXERCISE 5: SKIP NUMBER 10\n";

for ($i = 1; $i <= 20; $i++) {

    if ($i == 10) {
        continue;
    }

    echo $i . " ";
}
echo "\n";

// Expected result: 1 2 3 4 5 6 7 8 9 11 ... 20


// ------------------------------------------------------------
// Exercise 6: Print numbers from 1 to 100, but stop at 25.
// Use break to terminate the loop.
// ------------------------------------------------------------

echo "\nEXERCISE 6: STOP AT 25\n";

for ($i = 1; $i <= 100; $i++) {

    if ($i == 25) {
        break;
    }

    echo $i . " ";
}
echo "\n";

// Expected result: 1 2 3 ... 22 23 24
// The number 25 is not printed because break runs first.


// ============================================================
// END OF PHP LOOPS EXAMPLES
// ============================================================