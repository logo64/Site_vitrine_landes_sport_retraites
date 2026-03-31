<?php

$dsn = 'mysql:dbname=sport;host=localhost';
$user = 'Sport';
$password = 'Hnx3ujN3v81860gd';

try {
    $bdd = new PDO($dsn, $user, $password);
} catch (PDOException $e) {
    echo 'ERREUR : ' . $e->getMessage();
    die();
}
