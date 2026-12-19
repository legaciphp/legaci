<?php

return [

    // The disk a type-hinted Legaci\Storage\Disk uses.
    'default' => env('STORAGE_DISK', 'local'),

    'disks' => [

        // Files under storage/app. Set "url" when a web server or CDN serves them.
        'local' => [
            'driver' => 'local',
            'root' => storage_path('app'),
            'url' => env('STORAGE_URL'),
        ],

        // Other disks take a closure that returns a Flysystem adapter, such as
        // S3 after `composer require league/flysystem-aws-s3-v3`:
        //
        // 's3' => [
        //     'adapter' => fn () => new League\Flysystem\AwsS3V3\AwsS3V3Adapter(
        //         new Aws\S3\S3Client(['region' => env('AWS_REGION'), 'version' => 'latest']),
        //         env('AWS_BUCKET'),
        //     ),
        //     'url' => env('AWS_URL'),
        // ],

    ],

];
