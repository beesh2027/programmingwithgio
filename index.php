<?php
declare(strict_types=1);

/* Section from Video Course */

function sum(int|float ...$numbers){
    return array_sum($numbers);
}

$x="sum";
echo $x(1,2,3,4);

/* Annonomys Functions */

$sumAnon = function(int|float ...$numbers){
    return array_sum($numbers);
};
echo $sumAnon(1,2,3,4);

/* Local Scope Use & Passing Reference */
$x=1;
$sumAnonI = function(int|float ...$numbers) use ($x) { // use (&$x) for passing reference
    $x=15;
    echo $x;
    return array_sum($numbers);
};

/* Callables */

$array1= [1,2,3,4,5,6,7,8,9];

$array2= array_map(function($element){
 return $element*2;
} , $array1);

echo "<pre>";
print_r($array1);

print_r($array2);

echo "</pre>";


/**
 * ============================================================================
 *  PHP FUNCTIONS GUIDE
 *  Variable Functions, Anonymous Functions, Callables, Closures, Arrow Functions
 * ============================================================================
 *
 *  Run it from the terminal:   php php_functions_guide.php
 *  Or in the browser (wrap output in <pre>) via a local server.
 *
 *  Requires PHP 7.4+ (arrow functions). Section 3 also uses PHP 8.1+
 *  (first-class callable syntax).
 */

// Small helper to print section titles nicely
function section(string $title): void
{
    echo "\n" . str_repeat('=', 70) . "\n";
    echo "  $title\n";
    echo str_repeat('=', 70) . "\n";
}


/* ============================================================================
 * 1. VARIABLE FUNCTIONS
 * ============================================================================
 * IDEA: If a variable holds a STRING that is the name of a function,
 * putting () after the variable calls that function.
 *
 *     $name = 'strtoupper';
 *     $name('hello');   // same as strtoupper('hello')
 *
 * The function to call is decided at RUNTIME, not when you write the code.
 * Useful for: dynamic dispatch, simple plugin/hook systems, routing tables.
 *
 * CAUTIONS:
 *  - Language constructs (echo, print, isset, empty, unset, include...)
 *    are NOT functions, so they can't be called this way.
 *  - Never build the function name from user input without whitelisting it:
 *    it's a security hole (arbitrary function execution).
 */
section('1. VARIABLE FUNCTIONS');

function sayHello(string $name): string
{
    return "Hello, $name!";
}

function sayGoodbye(string $name): string
{
    return "Goodbye, $name!";
}

// The variable holds the function's NAME as a string
$func = 'sayHello';
echo $func('Ahmed') . "\n";            // Hello, Ahmed!

// Re-assign to call a different function using the same syntax
$func = 'sayGoodbye';
echo $func('Ahmed') . "\n";            // Goodbye, Ahmed!

// Works with built-in functions too
$func = 'strtoupper';
echo $func('php is fun') . "\n";       // PHP IS FUN

// Choosing a function dynamically (e.g. based on an action name)
$action = 'sayHello';
if (function_exists($action)) {        // ALWAYS check before calling
    echo $action('World') . "\n";
}

// Variable METHODS and variable CLASSES work the same way
class Greeter
{
    public function hi(string $n): string      { return "Hi $n"; }
    public static function yo(string $n): string { return "Yo $n"; }
}

$obj    = new Greeter();
$method = 'hi';
echo $obj->$method('Sara') . "\n";             // Hi Sara  (variable method)

$static = 'yo';
echo Greeter::$static('Sara') . "\n";          // Yo Sara  (variable static method)

$class = 'Greeter';
$obj2  = new $class();                         // variable class name
echo $obj2->hi('Omar') . "\n";                 // Hi Omar


/* ============================================================================
 * 2. ANONYMOUS FUNCTIONS (a.k.a. lambdas)
 * ============================================================================
 * A function WITHOUT a name. You usually store it in a variable or pass it
 * directly as an argument.
 *
 *     $f = function ($x) { return $x * 2; };   // <-- note the ; at the end!
 *
 * Why the semicolon? Because it's an EXPRESSION being assigned, not a
 * function declaration.
 *
 * Under the hood, every anonymous function is an object of class `Closure`.
 *
 * Useful for: short one-off callbacks (array_map, usort, array_filter...)
 * where giving the function a name would be noise.
 */
section('2. ANONYMOUS FUNCTIONS');

// 2.1 Stored in a variable and called like a normal function
$square = function (int $n): int {
    return $n * $n;
};
echo "square(5) = " . $square(5) . "\n";       // 25

// 2.2 Proof that it's a Closure object
echo "Type: " . get_class($square) . "\n";     // Closure
var_dump($square instanceof Closure);          // bool(true)

// 2.3 Passed directly as an argument (the most common use)
$numbers = [1, 2, 3, 4, 5, 6];

$evens = array_filter($numbers, function (int $n): bool {
    return $n % 2 === 0;
});
echo "Evens: " . implode(', ', $evens) . "\n"; // 2, 4, 6

$doubled = array_map(function (int $n): int {
    return $n * 2;
}, $numbers);
echo "Doubled: " . implode(', ', $doubled) . "\n";

// 2.4 Sorting with a custom comparison
$people = [
    ['name' => 'Sara', 'age' => 30],
    ['name' => 'Ali',  'age' => 22],
    ['name' => 'Omar', 'age' => 27],
];
usort($people, function (array $a, array $b): int {
    return $a['age'] <=> $b['age'];            // spaceship operator
});
echo "Youngest first: " . implode(', ', array_column($people, 'name')) . "\n";

// 2.5 Immediately Invoked Function Expression (IIFE)
// Wrap in parentheses and call right away. Handy for isolating variables.
$result = (function (int $a, int $b): int {
    return $a + $b;
})(3, 4);
echo "IIFE result: $result\n";                 // 7

// 2.6 IMPORTANT: an anonymous function CANNOT see outer variables by default
$greeting = 'Hello';
$noAccess = function () {
    // echo $greeting;   // <-- Warning: Undefined variable (different scope!)
    return isset($greeting) ? 'sees it' : 'cannot see $greeting';
};
echo $noAccess() . "\n";                       // cannot see $greeting
// To access outer variables you need `use` (see Closures, section 4).


/* ============================================================================
 * 3. CALLABLES
 * ============================================================================
 * `callable` is NOT a function type — it's a TYPE HINT meaning
 * "anything PHP knows how to call". All of these are callables:
 *
 *   1. String name of a function ........ 'strtoupper'
 *   2. Anonymous function / Closure ..... function () {}  or  fn() => ...
 *   3. Array [object, 'method'] ......... [$obj, 'hi']
 *   4. Array [ClassName, 'staticMethod']  ['Greeter', 'yo']
 *   5. String 'Class::staticMethod' ..... 'Greeter::yo'
 *   6. Invokable object (has __invoke) .. new Multiplier(3)
 *   7. First-class callable syntax ...... strlen(...)  (PHP 8.1+)
 *
 * Functions that accept callbacks (array_map, usort, ...) take any of these.
 */
section('3. CALLABLES');

// A function that accepts ANY callable and uses it
function applyTwice(callable $fn, mixed $value): mixed
{
    return $fn($fn($value));
}

// 3.1 String function name
echo "1) string name:      " . applyTwice('trim', '  hi  ') . "|\n";

// 3.2 Closure
echo "2) closure:          " . applyTwice(fn($x) => $x * 2, 5) . "\n";   // 20

// 3.3 [object, 'method']
class MathOps
{
    public function addTen(int $n): int         { return $n + 10; }
    public static function triple(int $n): int  { return $n * 3; }
}
$ops = new MathOps();
echo "3) [obj, method]:    " . applyTwice([$ops, 'addTen'], 1) . "\n";   // 21

// 3.4 [ClassName, 'staticMethod'] and 'Class::method'
echo "4) [Class, static]:  " . applyTwice(['MathOps', 'triple'], 2) . "\n"; // 18
echo "5) 'Class::static':  " . applyTwice('MathOps::triple', 2) . "\n";     // 18

// 3.5 Invokable object: a class with __invoke() can be used like a function
class Multiplier
{
    public function __construct(private int $factor) {}

    public function __invoke(int $n): int
    {
        return $n * $this->factor;
    }
}
$times5 = new Multiplier(5);
echo "6) invokable:        " . applyTwice($times5, 2) . "\n";            // 50
echo "   direct call:      " . $times5(4) . "\n";                        // 20

// 3.6 First-class callable syntax (PHP 8.1+): turn ANY function into a Closure
// by writing (...) in place of the arguments.
$len = strlen(...);                       // Closure from built-in function
echo "7) first-class:      " . $len('abcdef') . "\n";                    // 6
$addTen = $ops->addTen(...);              // from an object method
$triple = MathOps::triple(...);           // from a static method
echo "   addTen(5)=" . $addTen(5) . ", triple(5)=" . $triple(5) . "\n";

// 3.7 Checking and calling callables manually
var_dump(is_callable('strtoupper'));      // true
var_dump(is_callable('no_such_function'));// false
var_dump(is_callable([$ops, 'addTen']));  // true

// call_user_func: call a callable with arguments
echo call_user_func('strtoupper', 'abc') . "\n";                        // ABC
// call_user_func_array: arguments passed as an ARRAY
echo call_user_func_array([$ops, 'addTen'], [5]) . "\n";                // 15
// Modern alternative: just use the spread operator
$args = [5];
echo $ops->addTen(...$args) . "\n";                                     // 15

// 3.8 Closure::fromCallable (older way to convert, works on PHP 7.1+)
$upper = Closure::fromCallable('strtoupper');
echo $upper('converted') . "\n";                                        // CONVERTED


/* ============================================================================
 * 4. CLOSURES
 * ============================================================================
 * A CLOSURE is an anonymous function that CAPTURES variables from the scope
 * where it was created. In PHP you capture them explicitly with `use (...)`.
 *
 *     $tax = 0.15;
 *     $withTax = function ($price) use ($tax) { return $price * (1 + $tax); };
 *
 * KEY RULES:
 *  - `use ($x)`   captures BY VALUE: a COPY taken when the closure is CREATED.
 *                 Later changes to the outer $x are NOT seen inside.
 *  - `use (&$x)`  captures BY REFERENCE: sees and can change the real variable.
 *  - Inside a class, a closure automatically gets `$this` (bound to the object).
 *
 * TERMINOLOGY NOTE: In PHP, "Closure" is also the name of the class that all
 * anonymous functions and arrow functions are instances of. In everyday talk,
 * "closure" usually means "an anonymous function that uses `use`".
 */
section('4. CLOSURES');

// 4.1 Capture by VALUE
$taxRate = 0.15;
$addTax = function (float $price) use ($taxRate): float {
    return round($price * (1 + $taxRate), 2);
};
echo "100 with tax: " . $addTax(100) . "\n";                  // 115

$taxRate = 0.50; // changing the outer variable AFTER creation...
echo "Still 15%: " . $addTax(100) . "\n";                    // ...still 115 (copy!)

// 4.2 Capture by REFERENCE (&)
$counter = 0;
$increment = function () use (&$counter): void {
    $counter++;                                              // modifies the real $counter
};
$increment();
$increment();
$increment();
echo "Counter after 3 calls: $counter\n";                    // 3

// 4.3 Capturing multiple variables
$prefix = 'Mr.';
$suffix = 'Esq.';
$formatName = function (string $name) use ($prefix, $suffix): string {
    return "$prefix $name, $suffix";
};
echo $formatName('Smith') . "\n";

// 4.4 Closure FACTORY: a function that RETURNS a closure.
// Each returned closure remembers its own captured $factor.
function makeMultiplier(int $factor): Closure
{
    return function (int $n) use ($factor): int {
        return $n * $factor;
    };
}
$double = makeMultiplier(2);
$triple = makeMultiplier(3);
echo "double(10)=" . $double(10) . ", triple(10)=" . $triple(10) . "\n";

// 4.5 Closure with PRIVATE STATE (a counter that remembers between calls)
function makeCounter(): Closure
{
    $count = 0;                                 // lives on inside the closure
    return function () use (&$count): int {
        return ++$count;
    };
}
$c1 = makeCounter();
$c2 = makeCounter();                            // independent from $c1
echo "c1: " . $c1() . ", " . $c1() . ", " . $c1() . "\n";   // 1, 2, 3
echo "c2: " . $c2() . "\n";                                  // 1

// 4.6 Closures inside classes automatically bind $this
class ShoppingCart
{
    private array $items = [];
    private float $discount = 0.10;

    public function add(string $name, float $price): static
    {
        $this->items[$name] = $price;
        return $this;
    }

    public function total(): float
    {
        // $this is available inside the closure automatically
        $sum = array_sum(array_map(function (float $p) {
            return $p * (1 - $this->discount);
        }, $this->items));
        return round($sum, 2);
    }
}
$cart = (new ShoppingCart())->add('Book', 20)->add('Pen', 5);
echo "Cart total (10% off): " . $cart->total() . "\n";        // 22.5

// 4.7 Rebinding $this: Closure::bind / bindTo / call
class Secret
{
    private string $code = '1234';
}
$peek = function () {
    return $this->code;                          // private property!
};
// bindTo(newThis, scope): run the closure "as if" it were inside Secret
$bound = $peek->bindTo(new Secret(), Secret::class);
echo "Peeked code: " . $bound() . "\n";                      // 1234
// call() = bind + invoke in one step
echo "Via call(): " . $peek->call(new Secret()) . "\n";      // 1234
// (Powerful, but break encapsulation, so use sparingly, e.g. in testing/frameworks.)

// 4.8 Static closures: no $this binding (saves memory, prevents accidents)
$pure = static function (int $a, int $b): int {
    return $a + $b;
};
echo "Static closure: " . $pure(2, 3) . "\n";


/* ============================================================================
 * 5. ARROW FUNCTIONS (PHP 7.4+)
 * ============================================================================
 * Short syntax for SIMPLE anonymous functions:
 *
 *     fn(params) => expression
 *
 * DIFFERENCES from a regular closure:
 *  1. Only ONE expression (no statements, no multi-line body, no `return`
 *     keyword; the expression's value IS the return value).
 *  2. Automatically captures outer variables BY VALUE: no `use` needed.
 *     (It only captures variables it actually uses.)
 *  3. Because capture is by value, it CANNOT modify outer variables.
 *  4. Nested arrow functions work, and the inner one sees outer variables too.
 *
 *   Regular closure:  function ($x) use ($y) { return $x + $y; }
 *   Arrow function:   fn($x) => $x + $y
 */
section('5. ARROW FUNCTIONS');

// 5.1 Basic syntax
$cube = fn(int $n): int => $n ** 3;
echo "cube(3) = " . $cube(3) . "\n";                        // 27

// 5.2 Compare closure vs arrow: same job
$rate = 0.2;
$closureVersion = function (float $p) use ($rate): float { return $p * (1 + $rate); };
$arrowVersion   = fn(float $p): float => $p * (1 + $rate);   // auto-captures $rate
echo "closure: " . $closureVersion(50) . " | arrow: " . $arrowVersion(50) . "\n";

// 5.3 Perfect for array functions: short and readable
$prices = [10, 20, 30, 40];
$discounted = array_map(fn($p) => $p * 0.9, $prices);
echo "Discounted: " . implode(', ', $discounted) . "\n";

$expensive = array_filter($prices, fn($p) => $p > 15);
echo "Over 15: " . implode(', ', $expensive) . "\n";

$total = array_reduce($prices, fn($carry, $p) => $carry + $p, 0);
echo "Total: $total\n";

// 5.4 Sorting by a field
$users = [
    ['name' => 'Sara', 'age' => 30],
    ['name' => 'Ali',  'age' => 22],
];
usort($users, fn($a, $b) => $a['age'] <=> $b['age']);
echo "Sorted: " . implode(', ', array_column($users, 'name')) . "\n";

// 5.5 Captured by VALUE: it takes a snapshot when created, and can't change
// the outer variable
$x = 1;
$tryToChange = fn() => $x++;     // increments its own COPY only
echo "Outer \$x is still: $x\n";                             // 1
// If you need to modify an outer variable, use a regular closure with &:
$y = 1;
$realChange = function () use (&$y) { $y++; };
$realChange();
echo "Outer \$y is now: $y\n";                               // 2

// 5.6 Nested arrow functions
$add = fn(int $a) => fn(int $b) => $a + $b;   // inner sees $a automatically
echo "Curried add(2)(3) = " . $add(2)(3) . "\n";             // 5

// 5.7 Arrow functions inside classes also get $this
class PriceList
{
    public function __construct(private float $vat = 0.14) {}

    public function withVat(array $prices): array
    {
        return array_map(fn($p) => round($p * (1 + $this->vat), 2), $prices);
    }
}
echo "With VAT: " . implode(', ', (new PriceList())->withVat([100, 200])) . "\n";

// 5.8 What arrow functions CAN'T do (multi-statement logic):
//     fn($x) => { $y = $x * 2; return $y; }   // SYNTAX ERROR
// Use a regular anonymous function for that:
$multi = function (int $x): int {
    $y = $x * 2;
    return $y + 1;
};
echo "Multi-statement closure: " . $multi(5) . "\n";         // 11


/* ============================================================================
 * 6. QUICK COMPARISON & WHEN TO USE WHAT
 * ============================================================================
 *
 * | Feature              | Variable fn | Anonymous fn   | Closure (use) | Arrow fn   |
 * |----------------------|-------------|----------------|---------------|------------|
 * | Has a name?          | Yes (string)| No             | No            | No         |
 * | Syntax               | $f()        | function(){}   | function() use| fn() =>    |
 * | Access outer vars    | N/A         | No             | Yes (use)     | Auto (copy)|
 * | Modify outer vars    | N/A         | No             | Yes (&)       | No         |
 * | Multiple statements  | Yes         | Yes            | Yes           | No (1 expr)|
 * | Is a Closure object? | No          | Yes            | Yes           | Yes        |
 *
 *  - Variable function ... pick a function by name at runtime
 *  - Anonymous function .. one-off callback, no outer variables needed
 *  - Closure (use) ....... need outer variables, by reference, or multi-line
 *  - Arrow function ...... short one-liner callback (the most common modern choice)
 *  - Callable ............ type hint for a parameter that accepts any of the above
 *
 * LARAVEL CONNECTION: closures and arrow functions are everywhere in Laravel:
 * route definitions (Route::get('/', function () {...})), collections
 * ($items->map(fn($i) => ...)), query builder callbacks, and service
 * container bindings.
 */
section('6. PUTTING IT ALL TOGETHER');

// Mini example combining everything: a tiny pipeline processor
function pipeline(array $data, callable ...$steps): array
{
    foreach ($steps as $step) {                   // each step is a callable
        $data = $step($data);
    }
    return $data;
}

$minAge = 18;
$result = pipeline(
    [['n' => 'Ali', 'age' => 17], ['n' => 'Sara', 'age' => 30], ['n' => 'Omar', 'age' => 25]],
    fn($rows) => array_filter($rows, fn($r) => $r['age'] >= $minAge),    // arrow
    function ($rows) { usort($rows, fn($a, $b) => $b['age'] <=> $a['age']); return $rows; }, // closure
    fn($rows) => array_column($rows, 'n'),                               // arrow
    'array_values'                                                        // variable-function string!
);
echo "Adults, oldest first: " . implode(', ', $result) . "\n";           // Sara, Omar

echo "\nDone!\n";