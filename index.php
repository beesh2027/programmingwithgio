<?php
/* STRINGS */

$firstname = 'Omar';
$lastName = "Shalabawi";
// Never use single quotes
echo $firstname[0];
$firstname[0] = 'M';

// Heredoc

// Here can write html // Don't use now doc
$text= <<<TEXT
Line1 $firstname
Line2 $lastName
Line3
TEXT;

echo nl2br($text);

// Nowdoc

$text= <<<TEXT
Line1 $firstname
Line2 $lastName
Line3
TEXT;

echo '<br />';
echo nl2br($text);

?>

