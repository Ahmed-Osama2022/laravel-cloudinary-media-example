<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use Illuminate\Http\Request;

class CloudinaryController extends Controller
{
  public function uploadFile(Request $request)
  {
    // Validation first for filetype and size, etc...
    $validated = $request->validate([
      // For all types of files
      'name' => 'required|string|max:20|min:3',
      'file' => 'required|file|max:10240', // 10MB
      // 'file' => 'required|file|mimes:jpg,png,pdf|max:2048',
    ]);

    if ($validated) {
      // Upload any file type using cloudinary
      // return ApiResponse::sendResponse(
      //   200,
      //   'This is a test for the response',
      //   $request->file('file')
      // ); // TEST:

      $uploaded_file = $request->file('file');

      $uploadedFileUrl = cloudinary($uploaded_file->getRealPath())->getSecurePath();

      return ApiResponse::sendResponse(
        200,
        'This is a test for the response',
        $uploadedFileUrl
      ); // TEST:
    }



    return ApiResponse::sendResponse(404, 'Error happens, please try again!', []);
  }
}
