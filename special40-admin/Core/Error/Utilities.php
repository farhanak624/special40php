<?php

namespace Core\Error;

use App\Configs\Project;
use App\ResponseCodes;
use Throwable;

trait Utilities
{
    private static function processErrorMessage(Throwable $ex): array {
        $code = $ex->getCode();
        $msg = $ex->getMessage();
        if (Project::$production) {
            switch ($code) {
                case ResponseCodes::$validationError['code']:
                    $msg = $ex->getMessage();
                    break;
                case ResponseCodes::$notFound['code']:
                    $msg = "Resource not found";
                    break;
                case ResponseCodes::$badRequest['code']:
                    $msg = "Invalid request";
                    break;
                case ResponseCodes::$notAuthorized['code']:
                    $msg = 'Unauthorized attempt';
                    break;
                case ResponseCodes::$notAuthenticated['code']:
                    $msg = 'Not authenticated';
                    break;
                case ResponseCodes::$loginFailure['code']:
                    $msg = 'Invalid credentials';
                    break;
                case ResponseCodes::$userExists['code']:
                    $msg = 'User already exists';
                    break;
                case ResponseCodes::$userNotExist['code']:
                    $msg = "User does not exist";
                    break;
                default:
                    $code = 500;
                    $msg = "An error occurred!";
            }
        }
        return [
            'msg' => $msg,
            'code' => $code
        ];
    }

    /**
     * Get the appropriate template for a given error code and language
     *
     * @param string $code
     * @param string $language
     * @return string|null
     */
    private static function getTemplateForErrorCode(string $code, string $language): ?string {
        switch ($code) {
            case ResponseCodes::$notFound['code']:
            case ResponseCodes::$validationError['code']:
                return "error-pages/404.twig";
            case ResponseCodes::$notAuthorized['code']:
                return "error-pages/403.twig";
            case ResponseCodes::$notAuthenticated['code']:
            case ResponseCodes::$loginFailure['code']:
                header('Location: /authentication/login');
                return null;
            default:
                return "error-pages/500.twig";
        }
    }
}