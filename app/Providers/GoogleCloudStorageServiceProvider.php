<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Storage;
use Google\Cloud\Storage\StorageClient;

class GoogleCloudStorageServiceProvider extends ServiceProvider
{
    public function register()
    {
        Storage::extend('google', function ($app, $config) {
            $client = new StorageClient([
                'keyFilePath' => $config['key_file'], // Path sa iyong Google Cloud Service Account Key file (JSON)
                'projectId' => $config['project_id'],
            ]);

            return new \Illuminate\Filesystem\FilesystemAdapter(
                new \GoogleCloudStorage\GoogleCloudStorageFilesystem($client, $config['bucket']),
                $app['files']
            );
        });
    }

    public function boot()
    {
        //
    }
}
