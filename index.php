<?php
declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| PHP Functions: A Guide with Examples
|--------------------------------------------------------------------------
| Run this file with:  php php-functions-examples.php
|
| A function is a reusable block of code. You write it once, then call it
| as many times as you want.
|
| Basic syntax:
|
|   function functionName(parameters): returnType
|   {
|       // code
|       return $value;
|   }
|
| `declare(strict_types=1);` (top of file) makes PHP strict about types:
| passing "5" (string) to an int parameter throws an error instead of
| silently converting. It is good practice and Laravel code uses it often.
*/


// ---------------------------------------------------------------------------
// 1. The simplest function: no parameters, no return value
// ---------------------------------------------------------------------------
// `void` means the function does not return anything.
function sayHello(): void
{
    echo "Hello, world!\n";
}

sayHello(); // Calling the function: prints "Hello, world!"


// ---------------------------------------------------------------------------
// 2. Function with parameters
// ---------------------------------------------------------------------------
// Parameters are inputs. Here `string $name` means $name must be a string.
function greet(string $name): void
{
    echo "Hello, $name!\n";
}

greet("Ahmed");  // Hello, Ahmed!
greet("Sara");   // Hello, Sara!


// ---------------------------------------------------------------------------
// 3. Function that returns a value
// ---------------------------------------------------------------------------
// `: int` after the parentheses is the return type.
// `return` sends a value back to whoever called the function.
function add(int $a, int $b): int
{
    return $a + $b;
}

$sum = add(5, 3);
echo "5 + 3 = $sum\n"; // 5 + 3 = 8


// ---------------------------------------------------------------------------
// 4. Default parameter values
// ---------------------------------------------------------------------------
// If the caller doesn't pass an argument, the default is used.
// Parameters with defaults should come AFTER required ones.
function welcome(string $name, string $greeting = "Welcome"): string
{
    return "$greeting, $name!";
}

echo welcome("Omar") . "\n";            // Welcome, Omar!
echo welcome("Omar", "Good morning") . "\n"; // Good morning, Omar!


// ---------------------------------------------------------------------------
// 5. Named arguments (PHP 8+)
// ---------------------------------------------------------------------------
// You can pass arguments by name, in any order. Very readable, and used a
// lot in modern Laravel code.
echo welcome(greeting: "Hi", name: "Laila") . "\n"; // Hi, Laila!


// ---------------------------------------------------------------------------
// 6. Nullable types and union types
// ---------------------------------------------------------------------------
// `?string` means "a string OR null".
function describeUser(string $name, ?int $age = null): string
{
    if ($age === null) {
        return "$name (age unknown)";
    }
    return "$name is $age years old";
}

echo describeUser("Mona") . "\n";      // Mona (age unknown)
echo describeUser("Mona", 25) . "\n";  // Mona is 25 years old

// Union type: accepts int OR float, and returns int OR float.
function double(int|float $number): int|float
{
    return $number * 2;
}

echo double(4) . "\n";    // 8
echo double(2.5) . "\n";  // 5


// ---------------------------------------------------------------------------
// 7. Returning multiple values (using an array)
// ---------------------------------------------------------------------------
// A function can return only one value, but that value can be an array.
function minMax(array $numbers): array
{
    return [
        'min' => min($numbers),
        'max' => max($numbers),
    ];
}

$result = minMax([4, 9, 1, 7]);
echo "Min: {$result['min']}, Max: {$result['max']}\n"; // Min: 1, Max: 9

// Destructuring the array into separate variables:
['min' => $lowest, 'max' => $highest] = minMax([10, 20, 30]);
echo "Lowest: $lowest, Highest: $highest\n";


// ---------------------------------------------------------------------------
// 8. Variadic functions (any number of arguments)
// ---------------------------------------------------------------------------
// `...$numbers` collects all extra arguments into an array.
function sumAll(int ...$numbers): int
{
    return array_sum($numbers);
}

echo sumAll(1, 2, 3) . "\n";        // 6
echo sumAll(10, 20, 30, 40) . "\n"; // 100


// ---------------------------------------------------------------------------
// 9. Passing by reference (&)
// ---------------------------------------------------------------------------
// Normally PHP passes a COPY of the value. With `&`, the function changes
// the ORIGINAL variable.
function addTax(float &$price, float $rate = 0.14): void
{
    $price = $price + ($price * $rate);
}

$productPrice = 100.0;
addTax($productPrice);
echo "Price with tax: $productPrice\n"; // 114


// ---------------------------------------------------------------------------
// 10. Variable scope
// ---------------------------------------------------------------------------
// Variables created outside a function are NOT visible inside it
// (and vice versa). Pass what you need as parameters.
$siteName = "My Site";

function showSiteNameWrong(): void
{
    // echo $siteName; // This would give an "Undefined variable" warning.
}

function showSiteName(string $siteName): void
{
    echo "Site: $siteName\n"; // Works because we passed it in.
}

showSiteName($siteName);

// `static` keeps a variable's value between calls of the same function.
function counter(): int
{
    static $count = 0; // Initialized only once
    $count++;
    return $count;
}

echo counter() . "\n"; // 1
echo counter() . "\n"; // 2
echo counter() . "\n"; // 3


// ---------------------------------------------------------------------------
// 11. Recursion (a function that calls itself)
// ---------------------------------------------------------------------------
// Needs a "base case" to stop, otherwise it runs forever.
function factorial(int $n): int
{
    if ($n <= 1) {
        return 1; // Base case
    }
    return $n * factorial($n - 1);
}

echo "5! = " . factorial(5) . "\n"; // 120


// ---------------------------------------------------------------------------
// 12. Anonymous functions (closures)
// ---------------------------------------------------------------------------
// A function without a name, stored in a variable.
$square = function (int $x): int {
    return $x * $x;
};

echo $square(6) . "\n"; // 36

// To use an outside variable inside a closure, import it with `use`.
$taxRate = 0.14;
$withTax = function (float $price) use ($taxRate): float {
    return $price * (1 + $taxRate);
};

echo $withTax(200) . "\n"; // 228


// ---------------------------------------------------------------------------
// 13. Arrow functions (short closures, PHP 7.4+)
// ---------------------------------------------------------------------------
// Syntax: fn(parameters) => expression
// They automatically capture outside variables (no `use` needed).
$multiplier = 3;
$triple = fn(int $x): int => $x * $multiplier;

echo $triple(5) . "\n"; // 15


// ---------------------------------------------------------------------------
// 14. Functions as arguments (callbacks)
// ---------------------------------------------------------------------------
// Functions can be passed to other functions. PHP's built-in array_map,
// array_filter, usort etc. work this way, and so does Laravel's collections.
$numbers = [1, 2, 3, 4, 5, 6];

$squared = array_map(fn($n) => $n * $n, $numbers);
echo implode(", ", $squared) . "\n"; // 1, 4, 9, 16, 25, 36

$evens = array_filter($numbers, fn($n) => $n % 2 === 0);
echo implode(", ", $evens) . "\n";   // 2, 4, 6

// Your own function that accepts a callback:
function applyTwice(callable $fn, int $value): int
{
    return $fn($fn($value));
}

echo applyTwice(fn($x) => $x + 10, 5) . "\n"; // 25


// ---------------------------------------------------------------------------
// 15. Functions returning functions
// ---------------------------------------------------------------------------
function makeMultiplier(int $factor): Closure
{
    return fn(int $x): int => $x * $factor;
}

$timesTen = makeMultiplier(10);
echo $timesTen(7) . "\n"; // 70


// ---------------------------------------------------------------------------
// 16. First-class callable syntax (PHP 8.1+)
// ---------------------------------------------------------------------------
// Turn any existing function into a callable by adding (...)
$upper = strtoupper(...);
echo $upper("php is fun") . "\n"; // PHP IS FUN


// ---------------------------------------------------------------------------
// 17. Docblocks: documenting your functions
// ---------------------------------------------------------------------------
/**
 * Calculate the final price after discount.
 *
 * @param  float  $price     Original price
 * @param  float  $discount  Discount as a percentage (e.g. 10 for 10%)
 * @return float             Price after discount
 */
function applyDiscount(float $price, float $discount): float
{
    return $price - ($price * $discount / 100);
}

echo applyDiscount(200, 15) . "\n"; // 170


// ---------------------------------------------------------------------------
// 18. Putting it together: a small real-world example
// ---------------------------------------------------------------------------
function calculateInvoiceTotal(array $items, float $taxRate = 0.14): float
{
    $subtotal = array_sum(
        array_map(fn($item) => $item['price'] * $item['qty'], $items)
    );

    return round($subtotal * (1 + $taxRate), 2);
}

$cart = [
    ['name' => 'Keyboard', 'price' => 500, 'qty' => 1],
    ['name' => 'Mouse',    'price' => 150, 'qty' => 2],
];

echo "Invoice total: " . calculateInvoiceTotal($cart) . "\n"; // 912


/*
|--------------------------------------------------------------------------
| Quick tips
|--------------------------------------------------------------------------
| - Function names are NOT case-sensitive, but use camelCase by convention.
| - Always add parameter and return types: they catch bugs early.
| - Keep each function focused on ONE job.
| - Prefer returning values over echoing inside the function; it makes the
|   function reusable and testable.
| - In Laravel you'll mostly write functions as METHODS inside classes
|   (controllers, models), and use closures/arrow functions for routes and
|   collections, so everything above carries over directly.
*/