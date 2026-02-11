<?php

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/singleton.php';

use RefactoringGuru\Singleton\RealWorld\Singleton;

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

/**
 * DatabaseConnection implements the Singleton pattern to ensure only one database
 * connection exists throughout the application. This prevents multiple connections
 * from being created (resource control) and provides a global access point to the
 * database connection from anywhere in your application.
 */
class DatabaseConnection extends Singleton
{
    /**
     * MySQL Connection instance
     */
    private $connection;

    /**
     * Private constructor (Singleton)
     */
    protected function __construct()
    {
        $host = $_ENV['DB_HOST'];
        $dbName = $_ENV['DB_NAME'];
        $username = $_ENV['DB_USER'];
        $password = $_ENV['DB_PASS'];

        try {
            $this->connection = new \mysqli($host, $username, $password, $dbName);

            if ($this->connection->connect_error) {
                throw new \Exception("Connection failed: " . $this->connection->connect_error);
            }

            echo "Connected to MySQL successfully.\n";

        } catch (\Exception $e) {
            die("MySQL Connection failed: " . $e->getMessage());
        }
    }

    /**
     * Read first row from a table
     */
    public function readFromDB(string $tableName): void
    {
        try {
            $tableName = $this->connection->real_escape_string($tableName);
            $query = "SELECT * FROM `$tableName` LIMIT 1";
            $result = $this->connection->query($query);

            if ($result && $result->num_rows > 0) {
                $row = $result->fetch_assoc();
                print_r($row);
            } else {
                echo "No data found in table: $tableName\n";
            }

        } catch (\Exception $e) {
            echo "Read failed: " . $e->getMessage();
        }
    }

    /**
     * Static shortcut method
     * 
     * How it works:
     * 1. self::getInstance() - Calls the parent Singleton's getInstance() method
     *    which returns the single instance of DatabaseConnection
     * 2. ->readFromDB($tableName) - Calls the instance method on that singleton
     * 
     * This allows calling: DatabaseConnection::read("users")
     * Instead of: DatabaseConnection::getInstance()->readFromDB("users")
     */
    public static function read(string $tableName): void
    {
        self::getInstance()->readFromDB($tableName);
    }

}
