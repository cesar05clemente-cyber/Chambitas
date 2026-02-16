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
        if (!$this->storage) {
            return null; // Handle missing credentials gracefully or throw exception
        }

        $bucket = $this->storage->getBucket();
        $filename = $folder . '/' . uniqid() . '_' . $file->getClientOriginalName();
        
        $object = $bucket->upload(
            fopen($file->getRealPath(), 'r'),
            [
                'name' => $filename
            ]
        );

        // Make public or generate signed URL depending on needs. 
        // For now, assuming public read or signed URL is needed.
        // Let's return the signed URL for 100 years (effectively public linkage) 
        // or just the storage path if we want to generate it on fly.
        
        // Simpler: Return the media link if public, or just the path.
        // Let's return a long-lived signed URL for simplicity in this MVP.
        return $object->signedUrl(new \DateTime('+10 years'));
    }
}
