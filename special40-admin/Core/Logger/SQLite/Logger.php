<?php

namespace Core\Logger\SQLite;

use Core\Logger\SQLite\LoggerTable as LogTable;
use Core\Logger\Utilities;
use Exception;
use Throwable;
use function apache_request_headers;
use function json_encode;

class Logger
{

    use Utilities;

    private static function sanitizeGetAndPost($data): array
    {
        $keysToCheck = ['password', 'new_password', 'old_password', 'password_new', 'password_old','otp'];
        foreach ($keysToCheck as $key) {
            if (array_key_exists($key, $data)) {
                $data[$key] = '********';
            }
        }
        return $data;
    }

    private function sanitizeHeaders($headers): array
    {
        $keysToCheck = ['Authorization', 'authorization'];
        foreach ($keysToCheck as $key) {
            if (array_key_exists($key, $headers)) {
                $headers[$key] = '********';
            }
        }
        return $headers;
    }


    private function insert(Throwable|Exception|string $error, string $logType = "error", string $client = "public"): void
    {
        $_POST = $_POST ?? file_get_contents('php://input');
        $data = [
            'post' => static::sanitizeGetAndPost($_POST),
            'get' => static::sanitizeGetAndPost($_GET),
            'cookies' => $_COOKIE,
            'session' => $_SESSION
        ];

        $log = new LogTable();
        if ($error instanceof Throwable) {
            $log->responseTrace = $this->getExceptionTraceAsString($error);
            $log->line = $error->getLine();
            $log->file = $error->getFile();
            $log->responseMessage = $error->getMessage();
            $log->responseCode = $error->getCode();
        } else {
            $log->responseTrace = '';
            $log->line = '';
            $log->file = '';
            $log->responseMessage = $error;
            $log->responseCode = 000;
        }
        $log->client = $client;
        $log->clientInfo = json_encode($this->sanitizeHeaders(apache_request_headers()));
        $log->requests = json_encode($data);
        $log->url = $_SERVER['REQUEST_URI'];
        $log->logType = $logType;
        $log->domain = $_SERVER['SERVER_NAME'];
        $log->insert();
    }

    public function insertLog(string $message, string $client = 'public'): void
    {
        $this->insert($message, 'log', $client);
    }

    public function insertWarning(string $message, string $client = 'public'): void
    {
        $this->insert($message, 'warning', $client);
    }

    public function insertNotice(string $message, string $client = 'public'): void
    {
        $this->insert($message, 'notice', $client);
    }

    public function insertError(Throwable $exception, string $client = 'public'): void
    {
        $this->insert($exception, 'error', $client);
    }

    public function insertNonExceptionErrorLog(string $error, string $client = 'public'): void
    {
        $this->insert($error, 'error', $client);
    }

    public function getErrors(int $limit = 0, string $type = "", string $period = ""): array
    {

        $log = new LogTable();
        $sql = $this->getPeriodCondition($period);
        $values = [];
        if ($type != '') {
            if ($sql != "") {
                $sql .= " AND ";
            } else {
                $sql .= " WHERE ";
            }
            $sql .= 'log_type' . " = ? ";
            $values[] = $type;
        }
        $sql .= " ORDER BY datetime(dt) DESC ";
        if ($limit > 0) {
            $sql .= " LIMIT $limit";
        }
        return $log->selectRows(' * ', $sql, $values);
    }

    private function getPeriodCondition(string $period): string
    {
        $condition = "";
        if ($period == "today") {
            $condition = " WHERE date(dt) = date('now')";
        } elseif ($period == "yesterday") {
            $condition = " WHERE date(dt) = date('now','-1 day')";
        } elseif (str_contains($period, ',')) {
            $dates = explode(',', $period);
            $from = trim($dates[0]);
            $to = trim($dates[1]);
            $condition = " WHERE date(dt) BETWEEN '$from' AND '$to'";
        }
        return $condition;
    }

}
