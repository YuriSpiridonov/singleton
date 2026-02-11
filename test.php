<?php

require __DIR__ . '/DatabaseConnection.php';

echo "Started MySQL Test!\n";

// Compare Singleton instances
$db1 = DatabaseConnection::getInstance();
$db2 = DatabaseConnection::getInstance();

if ($db1 === $db2) {
    echo "DatabaseConnection has a single instance.\n";
} else {
    echo "DatabaseConnection instances are different.\n";
}

// Read first row from users table
$db1->read("users");

echo "Finished MySQL Test!\n";
