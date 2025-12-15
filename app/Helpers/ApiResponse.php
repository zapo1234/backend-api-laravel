<?php

namespace App\Helpers;

class ApiResponse
{
    /**
     * Réponse réussie (toujours status 200)
     *
     * @param mixed $data
     * @param string|null $message
     * @return \Illuminate\Http\JsonResponse
     */
    public static function success($data, $message = ''){
    return response()->json([
        'success' => true,
        'message' => $message,
        'data' => $data
    ], 200, [], JSON_UNESCAPED_UNICODE);
    }


    /**
     * Réponse erreur
     *
     * @param string|null $message
     * @param int $status
     * @param mixed $data
     * @return \Illuminate\Http\JsonResponse
     */
    public static function error(string $message = null, int $status = 400, $data = null)
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'data' => $data
        ], $status);
    }

    /**
     * 404 Not Found
     */
    public static function notFound(string $message = 'Ressource non trouvée')
    {
        return self::error($message, 404);
    }

    /**
     * 500 Internal Server Error
     */
    public static function serverError(string $message = 'Erreur serveur', $data = null)
    {
        return self::error($message, 500, $data);
    }
}
