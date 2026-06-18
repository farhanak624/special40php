<?php

namespace Core\Logger\SQLite;

use Exception;
use function get_called_class;

class LoggerTable extends \Library\Databases\SQLite\Wrapper
{
    public static string $tableName = 'log';
    public string $logType;
    public string $responseCode;
    public string $responseMessage;
    public string $responseTrace;
    public string $line;
    public string $file;
    public string $client = 'public';
    public string $url;
    public string $requests;
    public string $clientInfo;
    public string $domain = '';
    public mixed $dt = '';

    /**
     * @throws Exception
     */
    public function __construct()
    {
        foreach ($this as $key => $value) {
            if (property_exists($this, $key)) {
                $this->{$key} = static::$nullStringForTableClass;
            }
        }
        $this->dbPath = realpath(dirname($_SERVER['DOCUMENT_ROOT']) ).'/Logs/log.sqlite';
        $this->initialize(get_called_class(), $this);

    }

    /**
     * Creates the SQL query to create the table if it does not exist.
     *
     * @return string The SQL query for creating the table.
     */
    public function getCreateQuery(): string
    {
        return "
            CREATE TABLE IF NOT EXISTS " . static::$tableName ." (
                logType VARCHAR (255) NOT NULL,
                domain VARCHAR (255) NOT NULL,
                responseCode  VARCHAR (255) NOT NULL,
                responseMessage  TEXT,
                line  VARCHAR (255),
                file  VARCHAR (255),
                responseTrace  TEXT,
                client VARCHAR (255),
                url VARCHAR (255),
                clientInfo TEXT,
                requests TEXT,
                dt DATETIME DEFAULT CURRENT_TIMESTAMP
            )
            ";
    }

}
