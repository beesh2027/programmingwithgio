<?php
/* Control Structures (if / else/ elseif/ else if) */
$score="A";
if ($score<=0||$score<=100) {

    if ($score > 90) {
        echo "A";
        if ($score >= 95) {
            echo "+";
        }
    } elseif ($score >= 80) {
        echo "B";
    } elseif ($score >= 65) {
        echo "C";
    } elseif ($score >= 50) {
        echo "D";
    } else {
        echo "F";
    }
}
else
{
    echo "Invalid Score";
}
?>

