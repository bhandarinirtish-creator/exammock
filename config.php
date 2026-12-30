<?php

if (PHP_SAPI === 'cli-server') {
    // PHP -S on your computer through the tunnel
    $host = '127.0.0.1;port=3307';
} else {
    // On the Herald server
    $host = 'localhost';
}

$db = 'np03cs4s260011';
$user = 'np03cs4s260011';
$pass = 'kAFRK6pEDaHCwJ';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";