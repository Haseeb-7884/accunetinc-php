<?php

namespace App\Http\Controllers;

use App\Services\Cloudinary;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** Gives admins and approved vendors permission to upload a picture straight to Cloudinary. */
class UploadController extends Controller
{
    public function __invoke(Request $request, Cloudinary $cloudinary): JsonResponse
    {
        $vendor = $request->user()->vendor;
        abort_unless($request->user()->isAdmin() || $vendor?->isApproved(), 403, "Your vendor account isn't approved yet.");
        if (! $cloudinary->isConfigured()) {
            $this->refuse("Image uploads aren't connected yet (Cloudinary keys missing).");
        }

        return response()->json($cloudinary->signedUpload($vendor->id ?? 'admin'));
    }
}
