<?php
$mysqli = new mysqli('localhost', 'root', '');
if ($mysqli->connect_error) {
    die('Connect Error (' . $mysqli->connect_errno . ') ' . $mysqli->connect_error . PHP_EOL);
}
if ($mysqli->query('CREATE DATABASE IF NOT EXISTS veterinaria_db')) {
    echo "Database veterinaria_db created successfully.\n";
} else {
    echo "Error creating database: " . $mysqli->error . "\n";
}
$mysqli->close();
