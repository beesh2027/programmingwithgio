<?php

/*
 BOOLEANS
*/

$isComplete='false';

// integers 0 -0 false
// floats 0.0 -0.0 false
// '' = false
// '0' = false
// [] = false
// null = false

//var_dump(is_bool($isComplete));

if($isComplete){
    // do something
    echo 'success';
} else {
    // do something
    echo 'fail';
}

?>

