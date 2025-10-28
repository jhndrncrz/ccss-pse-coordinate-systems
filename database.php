<?php

$hostname = 'localhost';
$username = 'root';
$password = '';
$database_name = 'cruz_pse';
$port = 3306;

$db = new mysqli($hostname, $username, $password, $database_name, $port);

if ($db->connect_error) {
    die('Connection error: ' . $db->connect_error);
}