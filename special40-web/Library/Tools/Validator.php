<?php

namespace Library\Tools;

use App\ResponseCodes;
use Exception;

class Validator
{
    /**
     * Validate an array of variables based on their defined conditions.
     *
     * @param array $array An array of variables with their validation rules.
     * @return void
     * @throws Exception If any validation rule fails.
     */
    public function validate(array $array): void
    {

        try {
            foreach ($array as $variable) {
                if (trim($variable['condition']) == "") {
                    continue;
                }
                $conditions = explode('-', $variable['condition']);
                foreach ($conditions as $condition) {
                    $params = explode(',', $condition);
                    if ($params[0] !== "array" && $params[0] !== "bool") {
                        $variable['value'] = htmlspecialchars_decode($variable['value']);
                    }

                    switch ($params[0]) {
                        case 'int':
                            $this->validateInt($variable['name'], $variable['value'], $params[1] ?? null, $params[2] ?? null);
                            break;
                        case 'float':
                            $this->validateFloat($variable['name'], $variable['value'], $params[1] ?? null, $params[2] ?? null);
                            break;
                        case 'string':
                            $this->validateString($variable['name'], $variable['value'], $params[1] ?? null, $params[2] ?? null);
                            break;
                        case 'email':
                            $this->validateEmail($variable['name'], $variable['value']);
                            break;
                        case 'bool':
                            $this->validateBool($variable['name'], $variable['value']);
                            break;
                        case 'date':
                            $this->validateDate($variable['name'], $variable['value']);
                            break;
                        case 'json':
                            $this->validateJSON($variable['name'], $variable['value']);
                            break;
                        case 'array':
                            $this->validateArray($variable['name'], $variable['value']);
                            break;
                        case 'base64':
                            $this->validateBase64($variable['name'], $variable['value']);
                            break;
                        case 'required':
                            $this->validateRequired($variable['name'], $variable['value']);
                            break;
                        default:
                            throw new Exception("Unknown validation type: $params[0]", ResponseCodes::$validationError['code']);
                    }
                }
            }
        } catch (Exception $e) {
            throw new Exception($e->getMessage(), ResponseCodes::$validationError['code']);
        }
    }

    /**
     * Validate if the value is an integer and within optional min and max values.
     *
     * @param string $varName The name of the variable.
     * @param mixed $value The value to validate.
     * @param int|null $min Optional minimum value.
     * @param int|null $max Optional maximum value.
     * @return void
     * @throws Exception If validation fails.
     */
    private function validateInt(string $varName, mixed $value, ?int $min = null, ?int $max = null): void
    {
        $value = $value + 0;
        if (filter_var($value, FILTER_VALIDATE_INT) === false) {
            throw new Exception("$varName is not an integer", ResponseCodes::$validationError['code']);
        }
        if ($min !== null && $value < $min) {
            throw new Exception("Value of $varName is less than $min", ResponseCodes::$validationError['code']);
        }
        if ($max !== null && $value > $max) {
            throw new Exception("Value of $varName is greater than $max", ResponseCodes::$validationError['code']);
        }
    }

    /**
     * Validate if the value is a float and within optional min and max values.
     *
     * @param string $varName The name of the variable.
     * @param mixed $value The value to validate.
     * @param float|null $min Optional minimum value.
     * @param float|null $max Optional maximum value.
     * @return void
     * @throws Exception If validation fails.
     */
    private function validateFloat(string $varName, mixed $value, ?float $min = null, ?float $max = null): void
    {
        $value = $value + 0;
        if (!is_numeric($value)) {
            throw new Exception("$varName is not a float " . gettype($value) . ", " . $value, ResponseCodes::$validationError['code']);
        }
        if ($min !== null && $value < $min) {
            throw new Exception("Value of $varName is less than $min", ResponseCodes::$validationError['code']);
        }
        if ($max !== null && $value > $max) {
            throw new Exception("Value of $varName is greater than $max", ResponseCodes::$validationError['code']);
        }
    }

    /**
     * Validate if the value is a string and within optional min and max lengths.
     *
     * @param string $varName The name of the variable.
     * @param mixed $value The value to validate.
     * @param int|null $min Optional minimum length.
     * @param int|null $max Optional maximum length.
     * @return void
     * @throws Exception If validation fails.
     */
    private function validateString(string $varName, mixed $value, ?int $min = null, ?int $max = null): void
    {
        if (!is_string($value)) {
            throw new Exception("$varName is not a string", ResponseCodes::$validationError['code']);
        }
        if ($min !== null && strlen($value) < $min) {
            throw new Exception("Length of $varName is less than $min", ResponseCodes::$validationError['code']);
        }
        if ($max !== null && strlen($value) > $max) {
            throw new Exception("Length of $varName is greater than $max", ResponseCodes::$validationError['code']);
        }
    }

    /**
     * Validate if the value is a valid email address.
     *
     * @param string $varName The name of the variable.
     * @param mixed $value The value to validate.
     * @return void
     * @throws Exception If validation fails.
     */
    private function validateEmail(string $varName, mixed $value): void
    {
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("$varName is not a valid email address", ResponseCodes::$validationError['code']);
        }
    }

    /**
     * Validate if the value is a boolean.
     *
     * @param string $varName The name of the variable.
     * @param mixed $value The value to validate.
     * @return void
     * @throws Exception If validation fails.
     */
    private function validateBool(string $varName, mixed $value): void
    {
        if (!is_bool($value)) {
            throw new Exception("$varName is not a boolean", ResponseCodes::$validationError['code']);
        }
    }

    /**
     * Validate if the value is a valid date.
     *
     * @param string $varName The name of the variable.
     * @param mixed $value The value to validate.
     * @return void
     * @throws Exception If validation fails.
     */
    private function validateDate(string $varName, mixed $value): void
    {
        $formattedDate = str_replace('/', '-', $value);
        $dateParts = explode('-', $formattedDate);
        if (!checkdate($dateParts[1], $dateParts[0], $dateParts[2])) {
            throw new Exception("$varName is not a valid date", ResponseCodes::$validationError['code']);
        }
    }

    /**
     * Validate if the value is a valid JSON string.
     *
     * @param string $varName The name of the variable.
     * @param mixed $value The value to validate.
     * @return void
     * @throws Exception If validation fails.
     */
    private function validateJSON(string $varName, mixed $value): void
    {
        if (function_exists('json_validate')) {
            if (!json_validate($value, JSON_THROW_ON_ERROR)) {
                throw new Exception("$varName is not a valid JSON", ResponseCodes::$validationError['code']);
            }
        } else {
            json_decode($value);
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new Exception("$varName is not a valid JSON", ResponseCodes::$validationError['code']);
            }
        }
    }


    /**
     * Validate if the value is a base64 encoded string.
     *
     * @param string $varName The name of the variable.
     * @param mixed $value The value to validate.
     * @return void
     * @throws Exception If validation fails.
     */
    private function validateBase64(string $varName, mixed $value): void
    {
        if (empty(base64_decode($value, true))) {
            throw new Exception("$varName is not a valid base64 encoded string", ResponseCodes::$validationError['code']);
        }
    }

    /**
     * Validate if the value is set and not empty.
     *
     * @param string $varName The name of the variable.
     * @param mixed $value The value to validate.
     * @return void
     * @throws Exception If validation fails.
     */
    private function validateRequired(string $varName, mixed $value): void
    {
        if ($value === '' || $value === 0 || $value === null) {
            throw new Exception("$varName is required", ResponseCodes::$validationError['code']);
        }
    }

    /**
     * Validate if the value is an array.
     *
     * @param string $name The name of the variable.
     * @param mixed $value The value to validate.
     * @return void
     * @throws Exception
     */
    private function validateArray(mixed $name, mixed $value): void
    {
        if (!is_array($value)) {
            throw new Exception("$name is not an array", ResponseCodes::$validationError['code']);
        }
    }
}
