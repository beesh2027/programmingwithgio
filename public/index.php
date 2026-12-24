<?php

declare(strict_types = 1);

$root = dirname(__DIR__) . DIRECTORY_SEPARATOR;

define('APP_PATH', $root . 'app' . DIRECTORY_SEPARATOR);
define('FILES_PATH', $root . 'transaction_files' . DIRECTORY_SEPARATOR);
define('VIEWS_PATH', $root . 'views' . DIRECTORY_SEPARATOR);
$title="CSV READER BY PERADIVO SHALABAWI  ";

/* My Code Instructions in README.md) */
echo "$title <br/>";

require APP_PATH . 'App.php';
require APP_PATH . 'helpers.php';
    $files= getTransactionFiles(FILES_PATH);
    //var_dump($files);
    //var_dump(getTransactionFiles(VIEWS_PATH));
$transactions= [];
foreach ($files as $file) {
    $transactions = array_merge($transactions, getTransactions($file));
}
$totals= calculateTotals($transactions);
require VIEWS_PATH . 'transactions.php';
//var_dump($transactions);

//print_r($transactions);
