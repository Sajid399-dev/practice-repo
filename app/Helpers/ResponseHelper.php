<?php

namespace App\Helpers;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Response;

class ResponseHelper
{
    /**
     * Success Response
     *
     * @param  mixed  $data
     * @param  string  $message
     * @param  int  $statusCode
     */
    public static function success($data = null, $message = 'Request was successful', $statusCode = Response::HTTP_OK)
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $data
        ], $statusCode);
    }

    /**
     * Error Response
     *
     * @param  string  $message
     * @param  int  $statusCode
     */
    public static function error( $errors = null, $message = 'An error occurred',$statusCode = Response::HTTP_INTERNAL_SERVER_ERROR)
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
            'errors' => $errors
        ], $statusCode);
    }

    public static function validationError($errors, $message = 'Validation failed', $statusCode = Response::HTTP_UNPROCESSABLE_ENTITY)
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
            'errors' => $errors
        ], $statusCode);
    }
}