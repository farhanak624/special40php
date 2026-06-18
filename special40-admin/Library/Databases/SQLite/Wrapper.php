<?php

namespace Library\Databases\SQLite;

use Exception;
use PDO;

class Wrapper
{
    private PDO $connection;
    protected static string $nullStringForTableClass = "sdfoiqewa9e8fgnvqei";

    protected string $dbPath =  '';
    /*public static string $dbPath = '';*/
    private string $childClassName;
    private $childClassObject;
    public static string $dbnqOk = '---ok---';

    private static array $nonDataMembers = ['connection', 'childClassName', 'childClassObject', 'dbPath', 'nullStringForTableClass', 'dbnqOk'];

    /**
     * Initializes the database connection and sets the child class information.
     *
     * @param string $childClassName The name of the child class.
     * @param object $childClassObject The instance of the child class.
     * @return void
     * @throws Exception
     */
    protected function initialize(string $childClassName,  $childClassObject): void
    {
        $this->childClassName = $childClassName;
        $this->childClassObject = $childClassObject;
        $dbDir = dirname($this->childClassObject->dbPath);
        if (!is_dir($dbDir) && !mkdir($dbDir, 0777, true) && !is_dir($dbDir)) {
            throw new Exception("Failed to create directory: $dbDir",500);
        }
        if (!is_writable($dbDir)) {
            throw new Exception("Directory is not writable: $dbDir",500);
        }

        if (!file_exists($this->childClassObject->dbPath)) {
            $this->createDatabase();
        }
        try {
            $this->connection = new PDO("sqlite:" . realpath($this->childClassObject->dbPath));
        } catch (Exception $e) {
            throw new Exception("Failed to open database: " . $e->getMessage(),500);
        }
    }

    /**
     * Creates the SQLite database file and initializes the connection.
     *
     * @return void
     */
    private function createDatabase(): void
    {
        if (!touch($this->childClassObject->dbPath)) {
            throw new Exception("Failed to create database file: " . $this->childClassObject->dbPath,500);
        }
        if (!chmod($this->childClassObject->dbPath, 0777)) {
            throw new Exception("Failed to set permissions on database file: " . $this->childClassObject->dbPath,500);
        }
        if (!chown($this->childClassObject->dbPath, 'www-data')) {
            throw new Exception("Failed to change owner of database file: " . $this->childClassObject->dbPath,500);
        }
        $this->connection = new PDO("sqlite:" . realpath($this->childClassObject->dbPath));
        $this->connection->exec($this->childClassObject->getCreateQuery());
    }

    /**
     * Creates the table if it does not already exist.
     *
     * @return void
     */
    public function createTableIfNotExists(): void
    {
        $command = $this->childClassObject->getCreateQuery();
        $this->connection->exec($command);
    }

    /**
     * Inserts data into the table.
     *
     * @param string $specialCommands Special commands for additional operations (1=lastInsertId, 2=rowCount).
     * @return string
     */
    public function insert(string $specialCommands = '0'): string
    {
        $colCollection = "";
        $pdoPlaceholders = "";
        $values = [];

        foreach ($this->childClassObject as $key => $value) {
            if(in_array($key, static::$nonDataMembers)) {
                continue;
            }
            if ($value != static::$nullStringForTableClass) {
                if ($colCollection !== "") {
                    $colCollection .= ', ';
                    $pdoPlaceholders .= ', ';
                }
                $pdoPlaceholders .= '?';
                $colCollection .= $key;
                $values[] = $value;
            }
        }

        $tableName = $this->childClassName::$tableName;
        $this->createTableIfNotExists();
        $sql = "INSERT INTO $tableName ($colCollection) VALUES ($pdoPlaceholders);";
        return $this->executeNonQuery($sql, $values, $specialCommands);
    }

    /**
     * Updates data in the table using properties from the child class object.
     *
     * @param string $condition The condition for the UPDATE statement (e.g., "id = ?").
     * @param array $conditionValues The values to bind to the condition.
     * @return string
     */
    public function update(string $condition, array $conditionValues): string
    {
        $setClauses = [];
        $values = [];

        foreach ($this->childClassObject as $key => $value) {
            if(in_array($key, static::$nonDataMembers)) {
                continue;
            }
            if ($value != static::$nullStringForTableClass && property_exists($this->childClassObject, $key)) {
                $setClauses[] = "$key = ?";
                $values[] = $value;
            }
        }

        $setClause = implode(', ', $setClauses);
        $tableName = $this->childClassName::$tableName;
        $sql = "UPDATE $tableName SET $setClause WHERE $condition;";
        $values = array_merge($values, $conditionValues); // Merge condition values with update values

        return $this->executeNonQuery($sql, $values);
    }

    /**
     * Selects a single row from the table based on the condition.
     *
     * @param string $condition SQL condition for the SELECT statement.
     * @param array $values Values to bind to the SQL statement.
     * @return mixed
     */
    public function selectRow(string $condition, array $values)
    {
        $sql = "SELECT * FROM " . $this->childClassName::$tableName . ' ' . $condition;
        return $this->fetchIntoObject($sql, $values);
    }

    /**
     * Selects multiple rows from the table based on the columns and condition.
     *
     * @param string $columns Columns to select.
     * @param string $condition SQL condition for the SELECT statement.
     * @param array $values Values to bind to the SQL statement.
     * @return array|false
     */
    public function selectRows(string $columns, string $condition, array $values): false|array
    {
        $sql = "SELECT $columns FROM " . $this->childClassName::$tableName . ' ' . $condition;
        return $this->fetchClassRows($sql, $values);
    }

    /**
     * Fetches rows as objects of the child class.
     *
     * @param string $sql SQL query string.
     * @param array $values Values to bind to the SQL statement.
     * @return array|false
     */
    public function fetchClassRows(string $sql, array $values = []): array|false
    {
        $stmt = $this->connection->prepare($sql);
        $stmt->execute($values);
        return $stmt->fetchAll(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, $this->childClassName);
    }

    /**
     * Fetches a row into the instance of the child class.
     *
     * @param string $sql SQL query string.
     * @param array $values Values to bind to the SQL statement.
     * @return mixed
     */
    private function fetchIntoObject(string $sql, array $values = []): mixed
    {
        $stmt = $this->connection->prepare($sql);
        $stmt->setFetchMode(PDO::FETCH_INTO, $this->childClassObject);
        $stmt->execute($values);
        return $stmt->fetch();
    }

    /**
     * Executes a non-query SQL statement (INSERT, UPDATE, DELETE).
     *
     * @param string $sql SQL query string.
     * @param array $values Values to bind to the SQL statement.
     * @param int $specialCommands Special commands for additional operations (1=lastInsertId, 2=rowCount).
     * @return string
     */
    public function executeNonQuery(string $sql, array $values = [], int $specialCommands = 0): string
    {
        //print_r($sql);exit();
        //error_log("Executing SQL: $sql with values: " . implode(', ', $values));

        $stmt = $this->connection->prepare($sql);
        $stmt->execute($values);

        if ($specialCommands === 2) {
            return (string)$stmt->rowCount();
        } elseif ($specialCommands === 1) {
            return $this->connection->lastInsertId();
        }

        return static::$dbnqOk;
    }


}

