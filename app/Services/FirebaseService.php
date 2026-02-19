<?php

namespace App\Services;

use Kreait\Firebase\Factory;
use Illuminate\Http\UploadedFile;

class FirebaseService
{
    protected $storage;

    public function __construct()
    {
        $credentialsPath = config('services.firebase.credentials_file');

        if (file_exists($credentialsPath)) {
            $factory = (new Factory)->withServiceAccount($credentialsPath);
            $this->storage = $factory->createStorage();
        }
    }

    public function uploadFile(UploadedFile $file, $folder = 'uploads')
    {
        // LOCAL STORAGE IMPLEMENTATION
        // Store file in storage/app/public/$folder
        $path = $file->store($folder, 'public');

        // Return relative path or full URL
        // Returning path is better for DB, but for now let's return Storage::url($path)
        // so it looks like a URL.
        return \Illuminate\Support\Facades\Storage::url($path);
    }
}
