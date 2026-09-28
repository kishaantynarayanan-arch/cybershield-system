<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Filesystem Disk
    |--------------------------------------------------------------------------
    |
    | CyberShield uses Laravel Storage throughout the application:
    |
    | Storage::put()
    | Storage::get()
    | Storage::exists()
    | Storage::delete()
    | Storage::size()
    | Storage::download()
    |
    | Locally, files are stored inside storage/app/private.
    |
    | On Railway, FILESYSTEM_LOCAL_ROOT will be set to /data,
    | which is the mounted Railway persistent volume.
    |
    */

    'default' => env('FILESYSTEM_DISK', 'local'),


    /*
    |--------------------------------------------------------------------------
    | Filesystem Disks
    |--------------------------------------------------------------------------
    */

    'disks' => [

        /*
        |--------------------------------------------------------------------------
        | CYBERSHIELD PRIVATE FILE STORAGE
        |--------------------------------------------------------------------------
        |
        | LOCAL:
        |
        | storage/app/private
        |
        | RAILWAY:
        |
        | /data
        |
        | Railway will mount a persistent Volume at /data and the environment
        | variable FILESYSTEM_LOCAL_ROOT=/data will redirect this disk there.
        |
        | This means existing application code such as:
        |
        | Storage::put('employee_files/example.pdf', $content);
        |
        | automatically becomes:
        |
        | /data/employee_files/example.pdf
        |
        | on Railway.
        |
        */

        'local' => [

            'driver' => 'local',

            'root' => env(
                'FILESYSTEM_LOCAL_ROOT',
                storage_path('app/private')
            ),

            'serve' => true,

            'throw' => false,

            'report' => false,

        ],


        /*
        |--------------------------------------------------------------------------
        | PUBLIC STORAGE
        |--------------------------------------------------------------------------
        |
        | Used for public assets such as profile photos where applicable.
        |
        */

        'public' => [

            'driver' => 'local',

            'root' => storage_path('app/public'),

            'url' => env('APP_URL') . '/storage',

            'visibility' => 'public',

            'throw' => false,

            'report' => false,

        ],


        /*
        |--------------------------------------------------------------------------
        | AMAZON S3
        |--------------------------------------------------------------------------
        |
        | Left available for future CyberShield cloud-storage expansion.
        |
        */

        's3' => [

            'driver' => 's3',

            'key' => env('AWS_ACCESS_KEY_ID'),

            'secret' => env('AWS_SECRET_ACCESS_KEY'),

            'region' => env('AWS_DEFAULT_REGION'),

            'bucket' => env('AWS_BUCKET'),

            'url' => env('AWS_URL'),

            'endpoint' => env('AWS_ENDPOINT'),

            'use_path_style_endpoint' => env(
                'AWS_USE_PATH_STYLE_ENDPOINT',
                false
            ),

            'throw' => false,

            'report' => false,

        ],

    ],


    /*
    |--------------------------------------------------------------------------
    | Symbolic Links
    |--------------------------------------------------------------------------
    */

    'links' => [

        public_path('storage') =>
            storage_path('app/public'),

    ],

];