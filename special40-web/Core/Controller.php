<?php

namespace Core;

use App\Configs\Project;
use Library\Tools\JWTWrapper;
use Library\Tools\Validator;
use Exception;
use function htmlspecialchars;
use function json_encode;
use function trim;

/**
 * Abstract class Controller
 *
 * Base class for all controllers in the application. Provides methods for request validation,
 * privilege checks, and managing route parameters. Controllers extending this class must implement
 * the abstract methods `before()` and `after()`.
 */
abstract class Controller
{

    /**
     * @var array $routeParams Parameters from the route, such as controller and action names.
     */
    protected array $routeParams = [];

    /**
     * @var array $postRequest Array of POST data to validate.
     */
    protected  array $postRequest = [];

    /**
     * @var array $filesRequest Array of uploaded files to validate.
     */
    protected  array $filesRequest = [];
    /**
     * @var array $getRequest Array of GET data to validate.
     */
    protected  array $getRequest = [];
    /**
     * @var array $privileges Array of required privileges for the controller actions.
     */
    protected array $privileges = [];



    /**
     * @var array $post Processed and sanitized POST data.
     */
    protected array $post = [];

    /**
     * @var array $get Processed and sanitized GET data.
     */
    protected array $get = [];

    /**
     * @var array $files Processed file data from the request.
     */
    protected array $files = [];

    /**
     * @var bool $ajaxRequest Indicates if the current request is an AJAX request.
     */
    public static bool $ajaxRequest = false;

    /**
     * @var array $commonDataForView Common data shared across views.
     */
    public static array $commonDataForView = [];



    /**
     * @var bool|Validator $validator Instance of the Validator class used for validating request data.
     */
    private bool|Validator $validator = false;

    /**
     * Returns the current language set in the localization array.
     *
     * @return string The current language.
     */
    public static function getLanguage(): string
    {
        return Project::$localization['language'];
    }

    /**
     * Sets the route parameters for the controller.
     *
     * @param array $params An array of route parameters.
     * @return void
     */
    public function setRouteParams(array $params): void
    {
        $this->routeParams = $params;
    }

    /**
     * Controller constructor.
     * Initializes the Validator object.
     */
    public function __construct()
    {
        $this->validator = new Validator();
    }

    /**
     * Retrieves a specific route parameter.
     *
     * @param string $param The name of the route parameter to retrieve.
     * @return string The value of the specified route parameter.
     */
    public function getRoutParam(string $param): string
    {
        return $this->routeParams[$param];
    }

    /**
     * Method executed before the action method.
     * Must be implemented by the child class.
     */
    abstract function before();

    /**
     * Method executed after the action method.
     * Must be implemented by the child class.
     */
    abstract function after();

    /**
     * Magic method to call action methods dynamically.
     * Executes the `before()` and `after()` methods around the action.
     *
     * @param string $name The name of the method being called.
     * @param array $args Arguments passed to the method.
     * @throws Exception If the method does not exist.
     */
    public function __call(string $name, array $args)
    {
        $method = $name . 'Action';
        if (method_exists($this, $method)) {
            $this->before();
            call_user_func_array([$this, $method], $args);
            $this->after();
        } else {
            throw new Exception(message: "URL  $name not found", code: ResponseCodes::$notFound['code']);
        }
    }

    /**
     * Validates the request data based on POST, GET, and file inputs.
     *
     * @throws Exception If validation fails for any input.
     */
    public function validateRequest(): void
    {
        try {
            if (!empty($this->privileges)) {
                $this->validatePrivilege();
            }
            if (!empty($this->postRequest)) {
                $this->validatePostData();
            }
            if (!empty($this->getRequest)) {
                $this->validateGetData();
            }
            if (!empty($this->filesRequest)) {
                $this->validateFilesData();
            }
        } catch (Exception $e) {
            throw new Exception(message: $e->getMessage(), code: $e->getCode());
        }
    }

    /**
     * Validates user privileges for the current action.
     * Supports 'and' and 'or' conditions for privilege checks.
     *
     * @throws Exception If the user does not have the required privileges.
     */
    public function validatePrivilege(): void
    {
        $userData = (new JWTWrapper())->getPayload();
        $userPrivileges = $userData['privileges'];
        $requiredPrivileges = $this->privileges;

        foreach ($requiredPrivileges as $section => $privilege) {
            if (!empty($userPrivileges[$section])) {
                if (is_array($privilege)) {
                    if (isset($privilege['or'])) {
                        $orPrivileges = $privilege['or'];
                        $hasPrivilege = false;
                        foreach ($orPrivileges as $orPrivilege) {
                            if (in_array($orPrivilege, $userPrivileges[$section])) {
                                $hasPrivilege = true;
                                break;
                            }
                        }
                        if (!$hasPrivilege) {
                            throw new Exception(message: 'You do not have permission to perform this action', code: ResponseCodes::$notAuthorized['code']);
                        }
                    } else if (isset($privilege['and'])) {
                        if (!in_array($userPrivileges[$section], $privilege['and'])) {
                            throw new Exception(message: 'You do not have permission to perform this action', code: ResponseCodes::$notAuthorized['code']);
                        }
                    }
                } else {
                    if (!in_array($privilege, $userPrivileges[$section])) {
                        throw new Exception(message: 'You do not have permission to perform this action', code: ResponseCodes::$notAuthorized['code']);
                    }
                }
            } else {
                throw new Exception(message: 'You do not have permission to perform this action', code: ResponseCodes::$notAuthorized['code']);
            }
        }
    }

    /**
     * Validates the POST data against the specified conditions.
     *
     * @throws Exception If validation fails for any POST input.
     */
    private function validatePostData(): void
    {
        $variableConditionArray = [];
        if (empty($_POST) && file_get_contents('php://input') != '') {
            $inputJSON = file_get_contents('php://input');
            $_POST = json_decode($inputJSON, true);
        }

        foreach ($this->postRequest as $varName => $condition) {
            if (isset($_POST[$varName]) && is_array($_POST[$varName])) {
                $_POST[$varName] = json_encode($_POST[$varName]);
            }
            $this->post[$varName] = trim(htmlspecialchars($_POST[$varName] ?? ''));
            $variableConditionArray[] = [
                'name' => $varName,
                'condition' => $condition,
                'value' => $this->post[$varName]
            ];
        }
        $this->validator->validate($variableConditionArray);
    }

    /**
     * Validates the GET data against the specified conditions.
     *
     * @throws Exception If validation fails for any GET input.
     */
    private function validateGetData(): void
    {
        $variableConditionArray = [];

        foreach ($this->getRequest as $varName => $condition) {
            $this->get[$varName] = trim(htmlspecialchars($_GET[$varName] ?? ''));
            $variableConditionArray[] = [
                'name' => $varName,
                'condition' => $condition,
                'value' => $this->get[$varName]
            ];
        }

        $this->validator->validate($variableConditionArray);
    }

    /**
     * Validates the uploaded files against the specified conditions.
     *
     * @throws Exception If validation fails for any uploaded file.
     */
    private function validateFilesData(): void
    {
        foreach ($this->filesRequest as $varName => $condition) {
            $this->files[$varName] = $_FILES[$varName] ?? null;

            if ($condition !== "" && $this->files[$varName] == null) {
                throw new Exception(message: 'File ' . $varName . ' is not uploaded', code: ResponseCodes::$validationError['code']);
            }
        }
    }

    /**
     * Generates a JSON response for API requests.
     *
     * @param string $response The response status (e.g., "success" or "error").
     * @param mixed $data Optional data to include in the response.
     * @param string $message Optional message to include in the response.
     * @return string The JSON-encoded response string.
     */
    public static function generateResponseJson(string $response, mixed $data = '', string $message = ''): string
    {
        return json_encode(
            [
                'response' => $response,
                'data' => $data,
                'message' => $message
            ]
        );
    }
}


