<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use App\Models\Image;
use GuzzleHttp\Psr7\UploadedFile;
use Illuminate\Http\Request;

class CloudinaryController extends Controller
{
  public function uploadFile(Request $request)
  {
    // Validation first for filetype and size, etc...
    $validated = $request->validate([
      'name' => 'required|string|max:20|min:3',
      // For all types of files
      'file' => 'required|file|max:10240', // 10MB
      // 'file' => 'required|file|mimes:jpg,png,pdf|max:2048',
    ]);

    if ($validated) {
      // Upload any file type using cloudinary
      $uploaded_file = $request->file('file');

      // Upload
      // $upload = cloudinary()->uploadFile($uploaded_file->getRealPath());

      // Get original filename without extension
      $filename = pathinfo($uploaded_file->getClientOriginalName(),  PATHINFO_BASENAME);

      $upload = cloudinary()->uploadFile($uploaded_file->getRealPath(), [
        'public_id' => $filename,
        'resource_type' => 'auto', // auto-detect file type
      ]);
      $publicId = $upload->getPublicId();  // Get the public ID from the upload response
      $uploadedFileUrl = $upload->getSecurePath();

      // Get URL (using the public ID)
      $url = cloudinary()->getUrl($publicId);

      // Save the data to DB
      Image::create(
        [
          'public_id' => $publicId,
          'url' => $uploadedFileUrl,
        ]
      );

      // Send the (needed) data for the client
      return ApiResponse::sendResponse(
        201,
        'Saved with success.',
        [
          'publicId' => $publicId,
          'url' => $uploadedFileUrl,
        ]
      );
    }

    return ApiResponse::sendResponse(404, 'Error happened, please try again!', []);
  }
}
