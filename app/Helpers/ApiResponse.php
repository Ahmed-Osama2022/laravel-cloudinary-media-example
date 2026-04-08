<?php

namespace App\Helpers;

class ApiResponse
{

  public static function sendResponse(
    int $status = 200,
    ?string $message = null,
    // ?array $result = null
    mixed $result = null
  ) {
    return response()->json([
      'status' => $status,
      'message' => $message,
      'data' => $result,
    ]);
  }
}
