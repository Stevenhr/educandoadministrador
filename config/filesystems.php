<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Filesystem Disk
    |--------------------------------------------------------------------------
    |
    | Here you may specify the default filesystem disk that should be used
    | by the framework. The "local" disk, as well as a variety of cloud
    | based disks are available to your application. Just store away!
    |
    */

    'default' => env('FILESYSTEM_DRIVER', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Default Cloud Filesystem Disk
    |--------------------------------------------------------------------------
    |
    | Many applications store files both locally and in the cloud. For this
    | reason, you may specify a default "cloud" driver here. This driver
    | will be bound as the Cloud disk implementation in the container.
    |
    */

    'cloud' => env('FILESYSTEM_CLOUD', 's3'),

    /*
    |--------------------------------------------------------------------------
    | Filesystem Disks
    |--------------------------------------------------------------------------
    |
    | Here you may configure as many filesystem "disks" as you wish, and you
    | may even configure multiple disks of the same driver. Defaults have
    | been setup for each driver as an example of the required options.
    |
    | Supported Drivers: "local", "ftp", "s3", "rackspace"
    |
    */

    'disks' => [

        'local' => [
            'driver' => 'local',
            'root' => storage_path('app'),
        ],

        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => env('APP_URL').'/storage',
            'visibility' => 'public',
        ],

        's3' => [
            'driver' => 's3',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION'),
            'bucket' => env('AWS_BUCKET'),
        ],
        'perfil' => [
            'driver' => 'local',
            'root' => storage_path('app/public/assets/perfil'),
            'url' => env('APP_URL').'/educandoadministrador/storage/perfil',
            'visibility' => 'public',
        ],
        'perfilMatricula' => [
            'driver' => 'local',
            'root' => storage_path('app/public/assets/perfilMatricula'),
            'url' => env('APP_URL').'/educandoadministrador/storage/prefilMatricula/',
            'visibility' => 'public',
        ],
        'formularioInscripcion' => [
            'driver' => 'local',
            'root' => storage_path('app/public/assets/formularioInscripcion'),
            'url' => env('APP_URL').'/educandoadministrador/storage/formularioInscripcion/',
            'visibility' => 'public',
        ],
        'formularioMatricula' => [
            'driver' => 'local',
            'root' => storage_path('app/public/assets/formularioMatricula'),
            'url' => env('APP_URL').'/educandoadministrador/storage/formularioMatricula/',
            'visibility' => 'public',
        ],
        'formularioContrato' => [
            'driver' => 'local',
            'root' => storage_path('app/public/assets/formularioContrato'),
            'url' => env('APP_URL').'/educandoadministrador/storage/formularioContrato/',
            'visibility' => 'public',
        ],
        'formularioPagare' => [
            'driver' => 'local',
            'root' => storage_path('app/public/assets/formularioPagare'),
            'url' => env('APP_URL').'/educandoadministrador/storage/formularioPagare/',
            'visibility' => 'public',
        ],
        'formularioRegistroc' => [
            'driver' => 'local',
            'root' => storage_path('app/public/assets/formularioRegistroc'),
            'url' => env('APP_URL').'/educandoadministrador/storage/formularioRegistroc/',
            'visibility' => 'public',
        ],
        'formularioAfiliacion' => [
            'driver' => 'local',
            'root' => storage_path('app/public/assets/formularioAfiliacion'),
            'url' => env('APP_URL').'/educandoadministrador/storage/formularioAfiliacion/',
            'visibility' => 'public',
        ],
        'formularioVacunas' => [
            'driver' => 'local',
            'root' => storage_path('app/public/assets/formularioVacunas'),
            'url' => env('APP_URL').'/educandoadministrador/storage/formularioVacunas/',
            'visibility' => 'public',
        ],
        'formularioCertificadosM' => [
            'driver' => 'local',
            'root' => storage_path('app/public/assets/formularioCertificadosM'),
            'url' => env('APP_URL').'/educandoadministrador/storage/formularioCertificadosM/',
            'visibility' => 'public',
        ],
        'formularioCedulaF' => [
            'driver' => 'local',
            'root' => storage_path('app/public/assets/formularioCedulaF'),
            'url' => env('APP_URL').'/educandoadministrador/storage/formularioCedulaF/',
            'visibility' => 'public',
        ],
        'formularioCertificadoL' => [
            'driver' => 'local',
            'root' => storage_path('app/public/assets/formularioCertificadoL'),
            'url' => env('APP_URL').'/educandoadministrador/storage/formularioCertificadoL/',
            'visibility' => 'public',
        ],
        'formularioRecibo' => [
            'driver' => 'local',
            'root' => storage_path('app/public/assets/formularioRecibo'),
            'url' => env('APP_URL').'/educandoadministrador/storage/formularioRecibo/',
            'visibility' => 'public',
        ],
        'formularioPazySalvo' => [
            'driver' => 'local',
            'root' => storage_path('app/public/assets/formularioPazySalvo'),
            'url' => env('APP_URL').'/educandoadministrador/storage/formularioPazySalvo/',
            'visibility' => 'public',
        ],
        'formularioBoletin' => [
            'driver' => 'local',
            'root' => storage_path('app/public/assets/formularioBoletin'),
            'url' => env('APP_URL').'/educandoadministrador/storage/formularioBoletin/',
            'visibility' => 'public',
        ],
        'formularioRetiro' => [
            'driver' => 'local',
            'root' => storage_path('app/public/assets/formularioRetiro'),
            'url' => env('APP_URL').'/educandoadministrador/storage/formularioRetiro/',
            'visibility' => 'public',
        ],
        'formularioObservador' => [
            'driver' => 'local',
            'root' => storage_path('app/public/assets/formularioObservador'),
            'url' => env('APP_URL').'/educandoadministrador/storage/formularioObservador/',
            'visibility' => 'public',
        ],

        'formularioCarnetCovid' => [
            'driver' => 'local',
            'root' => storage_path('app/public/assets/formularioCarnetCovid'),
            'url' => env('APP_URL').'/educandoadministrador/storage/formularioCarnetCovid/',
            'visibility' => 'public',
        ],

        'trabajos' => [
            'driver' => 'local',
            'root' => storage_path('app/public/assets/trabajos'),
            'url' => env('APP_URL').'/educandoadministrador/storage/trabajos/',
            'visibility' => 'public',
        ],

        'evidencia' => [
            'driver' => 'local',
            'root' => storage_path('app/public/assets/evidencia'),
            'url' => env('APP_URL').'/storage/assets/evidencia/',
            'visibility' => 'public',
        ],

        'images_base64' => [
            'driver' => 'local', 
            'root' => storage_path('app/public/assets/fotosTem'), 
            'url' => env('APP_URL').'/educandoadministrador/storage/fotosTem', 
            'visibility' => 'public', 
        ],

        'circulares' => [
            'driver' => 'local',
            'root' => storage_path('app/public/assets/circulares'),
            'url' => env('APP_URL').'/storage/assets/circulares/',
            'visibility' => 'public',
        ],

        'evidenciasPermisos' => [
            'driver' => 'local',
            'root' => storage_path('app/public/assets/evidenciasPermisos'),
            'url' => env('APP_URL').'/storage/assets/evidenciasPermisos/',
            'visibility' => 'public',
        ],

        'entrevistasDocumentos' => [
            'driver' => 'local',
            'root' => storage_path('app/public/assets/entrevistasDocumentos'),
            'url' => env('APP_URL').'/storage/assets/entrevistasDocumentos/',
            'visibility' => 'public',
        ],
        'circularesEvidencias' => [
            'driver' => 'local',
            'root' => storage_path('app/public/assets/circularesEvidencias'),
            'url' => env('APP_URL').'/storage/assets/circularesEvidencias/',
            'visibility' => 'public',
        ],

        'desarrolloActividades' => [
            'driver' => 'local',
            'root' => storage_path('app/public/assets/desarrolloActividades'),
            'url' => env('APP_URL').'/storage/assets/desarrolloActividades/',
            'visibility' => 'public',
        ],

        'observador' => [
            'driver' => 'local',
            'root' => storage_path('app/public/assets/observador'),
            'url' => env('APP_URL').'/storage/assets/observador/',
            'visibility' => 'public',
        ],
        'csv_reports' => [
            'driver' => 'local',
            'root' => storage_path('app/public/assets/csv_reports'),
            'url' => env('APP_URL').'/educandoadministrador/storage/assets/csv_reports',
            'visibility' => 'public',
        ],

    ],
    'links' => [
        public_path('storage') => storage_path('app/public'),
        public_path('observador') => storage_path('app/public/assets/observador'),
    ],

   

];
