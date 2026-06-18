<?php

namespace Core;

class ResponseCodes {

    public static array $success = [
        'code' => 200,
        'msg' => 'Request was successful'
    ];

    public static array $userExists = [
        'code' => 106,
        'msg' => 'User already exists'
    ];
    public static array $userNotExist = [
        'code' => 105,
        'msg' => 'User not exists'
    ];
    public static array $badRequest = [
        'code' => 400,
        'msg' => 'Bad Formatted Request'
    ];

    public static array $notAuthorized = [
        'code' => 403,
        'msg' => 'Not Authorized'
    ];

    public static array $notFound = [
        'code' => 404,
        'msg' => 'Resource Not Found'
    ];


    public static array $methodNotAllowed = [
        'code' => 405,
        'msg' => 'Method Not Allowed'
    ];


    public static array $validationError = [
        'code' => 422,
        'msg' => 'Invalid Request Data'
    ];


    public static array $internalError = [
        'code' => 500,
        'msg' => 'Internal Server Error'
    ];


    public static array $notAuthenticated = [
        'code' => 401,
        'msg' => 'Not Authenticated'
    ];

    public static array $loginFailure = [
        'code' => 401,
        'msg' => 'Login Failure: Invalid credentials'
    ];
}

