<?php

/* Date & Time */

$currentTime = time();

echo $currentTime . "<br />";

echo $currentTime +5 * 24 * 60 * 60 . "<br />";

echo $currentTime - 60 * 60 *24 . "<br />";

echo date("Y-m-d H:i:s") . "<br />";

echo date("Y-m-d H:i:s", $currentTime +5 * 24 * 60 * 60 ) . "<br />";

echo date("Y-m-d H:i:s", $currentTime - 60 * 60 *24) . "<br />";