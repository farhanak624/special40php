<?php

namespace Library\Tools;

use App\ResponseCodes;
use Exception;


class ValidatorNew
{
    private function convertValue(string $field, mixed &$value, string $ruleName, array $params): bool
    {
        switch ($ruleName) {
            case 'int':
                if (is_numeric($value) && strpos($value, '.') === false) {
                    $value = (int)$value;
                    return true;
                }
                break;
            case 'float':
                if (is_numeric($value)) {
                    $value = (float)$value;
                    return true;
                }
                break;
            case 'string':
                if (is_scalar($value)) {
                    $value = (string)$value;
                    return true;
                }
                break;
            case 'boolean':
                if (in_array($value, ['true', 'false', 1, 0, '1', '0'], true)) {
                    $value = filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
                    return true;
                }
                break;
        }
        return false;
    }

    private function validateDate(string $varName, mixed $value, string $format = null, bool $isMongoDBDate = false): void
    {
        if ($isMongoDBDate) {
            if (!($value instanceof \MongoDB\BSON\UTCDateTime)) {
                throw new Exception("$varName is not a valid MongoDB date", ResponseCodes::$validationError['code']);
            }
        } elseif ($format) {
            $date = \DateTime::createFromFormat($format, $value);
            if (!$date || $date->format($format) !== $value) {
                throw new Exception("$varName does not match the format $format", ResponseCodes::$validationError['code']);
            }
        } else {
            $formattedDate = str_replace('/', '-', $value);
            $dateParts = explode('-', $formattedDate);
            if (!checkdate($dateParts[1], $dateParts[0], $dateParts[2])) {
                throw new Exception("$varName is not a valid date", ResponseCodes::$validationError['code']);
            }
        }
    }

    /**
     * Validates nested data against specified rules.
     *
     * This method processes data fields according to the rules provided.
     * It handles optional fields, nested arrays, and applies specific
     * validation rules. If a field is optional and its value is null,
     * validation for that field is skipped. For nested arrays, it recursively
     * validates each item using the specified sub-rules.
     *
     * @param array $data The data to be validated.
     * @param array $rules The validation rules for the data.
     * @param array $options Optional settings for validation:
     *                       - 'stopOnFirstError' (bool): Whether to stop on the first error.
     *                       - 'convertIfPossible' (bool): Whether to attempt conversion if validation fails.
     *
     * @return array An array of validation errors, if any, where keys represent
     *               field names and values are arrays of error messages.
     * Sample usage:
     * $data = [
     *      'user' => [
     *          'name' => 'John Doe',
     *          'email' => 'john.doe@example.com',
     *          'age' => '25', // This will be converted to an integer
     *          'languages' => ['English', 'Spanish', 'French'],
     *          'profile' => '{"bio": "Developer", "experience": 5}',
     *          'website' => 'https://example.com',
     *          'uuid' => '123e4567-e89b-12d3-a456-426614174000',
     *          'is_active' => 'true' // This will be converted to a boolean
     *      ],
     *      'settings' => [
     *          'notifications' => true,
     * '        theme' => 'dark'
     *      ],
     *      'posts' => [
     *          [
     *              'title' => 'First Post',
     *              'content' => 'This is the first post content.',
     *              'published_at' => '2023-10-01'
     *          ],
     *          [
     *              'title' => 'Second Post',
     *              'content' => 'This is the second post content.',
     *              'published_at' => '2023-10-02'
     *          ]
     *      ]
     * ];
     *
     * $rules = [
     *     'user' => [
     *         'name' => 'required|string|minLength:3|maxLength:50',
     *         'email' => 'required|email',
     *         'age' => 'required|int|min:18|max:99',
     *         'languages' => 'required|array',
     *         'profile' => 'required|json',
     *         'website' => 'required|url',
     *         'uuid' => 'required|uuid',
     *         'is_active' => 'required|boolean'
     *      ],
     *      'settings' => [
     *          'notifications' => 'required|boolean',
     *          'theme' => 'required|string|enum:light,dark'
     *      ],
     *      'posts' => [
     *          '*' => [
     *              'title' => 'required|string|minLength:3|maxLength:100',
     *              'content' => 'required|string|minLength:10',
     *              'published_at' => 'required|date:Y-m-d'
     *          ]
     *      ]
     * ];
     *
     * $options = [
     *      'stopOnFirstError' => true,
     *      'convertIfPossible' => true
     * ];
     */
    public function validate(array $data, array $rules, array $options = []): array
    {
        $errors = [];
        $stopOnFirstError = $options['stopOnFirstError'] ?? false;
        $convertIfPossible = $options['convertIfPossible'] ?? false;

        foreach ($rules as $fieldName => $fieldRules) {
            $fieldValue = $data[$fieldName] ?? null;
            $isOptional = strpos($fieldRules, 'optional') !== false;

            if ($isOptional && $fieldValue === null) {
                continue;
            }

            if (is_array($fieldRules) && isset($fieldRules['*'])) {
                if (is_array($fieldValue)) {
                    foreach ($fieldValue as $index => $item) {
                        $nestedErrors = $this->validate($item, $fieldRules['*'], $options);
                        if (!empty($nestedErrors)) {
                            $errors[$fieldName][$index] = $nestedErrors;
                            if ($stopOnFirstError) {
                                return $errors;
                            }
                        }
                    }
                } else {
                    $errors[$fieldName][] = "$fieldName must be an array";
                    if ($stopOnFirstError) {
                        return $errors;
                    }
                }
            } else {
                foreach (explode('|', $fieldRules) as $rule) {
                    if ($rule === 'optional') {
                        continue;
                    }

                    $ruleName = $rule;
                    $parameters = [];
                    if (strpos($rule, ':') !== false) {
                        [$ruleName, $paramStr] = explode(':', $rule);
                        $parameters = explode(',', $paramStr);
                    }
                    $methodName = 'validate' . ucfirst($ruleName);
                    if (method_exists($this, $methodName)) {
                        try {
                            $this->$methodName($fieldName, $fieldValue, ...$parameters);
                        } catch (Exception $e) {
                            if ($convertIfPossible && $this->convertValue($fieldName, $fieldValue, $ruleName, $parameters)) {
                                continue;
                            }
                            $errors[$fieldName][] = $e->getMessage();
                            if ($stopOnFirstError) {
                                return $errors;
                            }
                        }
                    }
                }
            }
        }
        return $errors;
    }

    private function validateEmail(string $varName, mixed $value): void
    {
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("$varName is not a valid email", ResponseCodes::$validationError['code']);
        }
    }

    private function validateEnum(string $varName, mixed $value, string ...$allowedValues): void
    {
        if (!in_array($value, $allowedValues)) {
            throw new Exception("$varName must be one of " . implode(', ', $allowedValues), ResponseCodes::$validationError['code']);
        }
    }

    private function validateFloat(string $varName, mixed $value): void
    {
        if (!is_numeric($value)) {
            throw new Exception("$varName must be a number", ResponseCodes::$validationError['code']);
        }
    }

    private function validateInt(string $varName, mixed $value): void
    {
        if (!is_numeric($value) || strpos($value, '.') !== false) {
            throw new Exception("$varName must be an integer", ResponseCodes::$validationError['code']);
        }
    }

    private function validateLength(string $varName, mixed $value, int $min, int $max): void
    {
        $length = strlen($value);
        if ($length < $min || $length > $max) {
            throw new Exception("$varName must be between $min and $max characters long", ResponseCodes::$validationError['code']);
        }
    }

    private function validateMaxLength(string $varName, mixed $value, int $max): void
    {
        $length = strlen($value);
        if ($length > $max) {
            throw new Exception("$varName must be at most $max characters long", ResponseCodes::$validationError['code']);
        }
    }

    private function validateMinLength(string $varName, mixed $value, int $min): void
    {
        $length = strlen($value);
        if ($length < $min) {
            throw new Exception("$varName must be at least $min characters long", ResponseCodes::$validationError['code']);
        }
    }

    private function validateRequired(string $varName, mixed $value): void
    {
        if ($value === null || $value === '') {
            throw new Exception("$varName is required", ResponseCodes::$validationError['code']);
        }
    }

    private function validateString(string $varName, mixed $value): void
    {
        if (!is_string($value)) {
            throw new Exception("$varName must be a string", ResponseCodes::$validationError['code']);
        }
    }

    private function validateUrl(string $varName, mixed $value): void
    {
        if (!filter_var($value, FILTER_VALIDATE_URL)) {
            throw new Exception("$varName is not a valid URL", ResponseCodes::$validationError['code']);
        }
    }

    private function validateUuid(string $varName, mixed $value): void
    {
        if (!preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/', $value)) {
            throw new Exception("$varName is not a valid UUID", ResponseCodes::$validationError['code']);
        }
    }

    private function validateArray(string $varName, mixed $value): void
    {
        if (!is_array($value)) {
            throw new Exception("$varName must be an array", ResponseCodes::$validationError['code']);
        }
    }

    private function validateBoolean(string $varName, mixed $value): void
    {
        if (!is_bool($value)) {
            throw new Exception("$varName must be a boolean", ResponseCodes::$validationError['code']);
        }
    }

    private function validateObject(string $varName, mixed $value): void
    {
        if (!is_object($value)) {
            throw new Exception("$varName must be an object", ResponseCodes::$validationError['code']);
        }
    }

    private function validateJson(string $varName, mixed $value)
    {
        if (!is_string($value) || !is_array(json_decode($value, true))) {
            throw new Exception("$varName must be a valid JSON string", ResponseCodes::$validationError['code']);
        }
    }


}
