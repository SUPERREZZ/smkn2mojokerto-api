<?php

return [
    'default' => 'default',

    'documentations' => [
        'default' => [
            'api' => [
                'title' => 'eSchool SMKN 2 Mojokerto API',
            ],

            'routes' => [
                /*
                 * Route untuk mengakses Swagger UI
                 */
                'api' => 'api/documentation',
            ],

            'paths' => [
                /*
                 * Gunakan absolute path untuk asset di UI
                 */
                'use_absolute_path' => env('L5_SWAGGER_USE_ABSOLUTE_PATH', true),

                /*
                 * Lokasi asset Swagger UI
                 */
                'swagger_ui_assets_path' => env(
                    'L5_SWAGGER_UI_ASSETS_PATH',
                    'vendor/swagger-api/swagger-ui/dist/'
                ),

                /*
                 * Nama file JSON dokumentasi
                 */
                'docs_json' => 'api-docs.json',

                /*
                 * Nama file YAML dokumentasi
                 */
                'docs_yaml' => 'api-docs.yaml',

                /*
                 * Format default yang dipakai Swagger UI
                 */
                'format_to_use_for_docs' => env('L5_FORMAT_TO_USE_FOR_DOCS', 'json'),

                /*
                 * Folder yang discan untuk anotasi OpenAPI
                 */
                'annotations' => [
                    base_path('app/Http/Controllers'),
                    base_path('app/OpenApi'),
                ],
            ],
        ],
    ],

    'defaults' => [
        'routes' => [
            /*
             * Route untuk file JSON/YAML yang sudah di-parse
             */
            'docs' => 'docs',

            /*
             * Route callback OAuth2 (kalau dipakai)
             */
            'oauth2_callback' => 'api/oauth2-callback',

            /*
             * Middleware untuk mengamankan akses dokumentasi
             */
            'middleware' => [
                'api' => [],
                'asset' => [],
                'docs' => [],
                'oauth2_callback' => [],
            ],

            /*
             * Opsi group route
             */
            'group_options' => [],
        ],

        'paths' => [
            /*
             * Lokasi penyimpanan file dokumentasi yang sudah digenerate
             */
            'docs' => storage_path('api-docs'),

            /*
             * Lokasi export view Swagger
             */
            'views' => base_path('resources/views/vendor/l5-swagger'),

            /*
             * Base path API (biasanya null, karena sudah di-handle di @OA\Server)
             */
            'base' => env('L5_SWAGGER_BASE_PATH', null),

            /*
             * Direktori yang dikecualikan dari scanning
             */
            'excludes' => [],
        ],

        'scanOptions' => [
            'default_processors_configuration' => [
                // biarkan default
            ],

            'analyser' => null,
            'analysis' => null,

            'processors' => [
                // contoh: custom processor
                // new \App\SwaggerProcessors\SchemaQueryParameter(),
            ],

            'pattern' => null,

            'exclude' => [],

            'open_api_spec_version' => env(
                'L5_SWAGGER_OPEN_API_SPEC_VERSION',
                \L5Swagger\Generator::OPEN_API_DEFAULT_SPEC_VERSION
            ),
        ],

        /*
         * Definisi security (Sanctum pakai Bearer token)
         */
        'securityDefinitions' => [
            'securitySchemes' => [
                'sanctum' => [
                    'type'         => 'http',
                    'scheme'       => 'bearer',
                    'bearerFormat' => 'Token',
                    'description' => 'Masukkan token Sanctum dengan format: Bearer {token}',
                    'name' => 'Authorization',
                    'in' => 'header',
                ],
            ],
            'security' => [
                [
                    'sanctum' => [],
                ],
            ],
        ],

        'generate_always' => env('L5_SWAGGER_GENERATE_ALWAYS', false),

        'generate_yaml_copy' => env('L5_SWAGGER_GENERATE_YAML_COPY', false),

        'proxy' => false,

        'additional_config_url' => null,

        'operations_sort' => env('L5_SWAGGER_OPERATIONS_SORT', null),

        'validator_url' => null,

        'ui' => [
            'display' => [
                'dark_mode' => env('L5_SWAGGER_UI_DARK_MODE', false),
                'doc_expansion' => env('L5_SWAGGER_UI_DOC_EXPANSION', 'none'),
                'filter' => env('L5_SWAGGER_UI_FILTERS', true),
            ],

            'authorization' => [
                'persist_authorization' => env('L5_SWAGGER_UI_PERSIST_AUTHORIZATION', false),

                'oauth2' => [
                    'use_pkce_with_authorization_code_grant' => false,
                ],
            ],
        ],

        'constants' => [
            'L5_SWAGGER_CONST_HOST' => env('L5_SWAGGER_CONST_HOST', 'http://localhost:8000'),
        ],
    ],
];
