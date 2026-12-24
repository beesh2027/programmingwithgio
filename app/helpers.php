<?php

declare(strict_types=1);

function formatDollarAmount (float $amount): string {

    $isNegative = $amount < 0;

    return ($isNegative ? '-' :'' ) . '$' . number_format(abs($amount), 2);
}

function formatDate (string $date): string {

    $dateObject = DateTime::createFromFormat("m/d/Y", $date);

    return $dateObject->format("M j Y");
}


