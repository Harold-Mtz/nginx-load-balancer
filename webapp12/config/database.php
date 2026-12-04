<?php

return [

    // Conexión por defecto de la aplicación.
    'default' => env('DB_CONNECTION', 'mariadb'),

    'connections' => [

        // Conexión principal: lecturas -> réplica (rocky-06), escrituras -> master (rocky-05).
        // 'sticky' => false: las lecturas siempre van a la réplica, incluso después de
        // una escritura en la misma petición (el master no recibe SELECT).
        'mariadb' => [
            'driver' => 'mariadb',
            'read' => [
                'host' => [env('DB_READ_HOST', env('DB_HOST', '127.0.0.1'))],
            ],
            'write' => [
                'host' => [env('DB_WRITE_HOST', env('DB_HOST', '127.0.0.1'))],
            ],
            'sticky' => false,
            'port' => env('DB_PORT', '3306'),
            'database' => env('DB_DATABASE', 'laravel'),
            'username' => env('DB_USERNAME', 'root'),
            'password' => env('DB_PASSWORD', ''),
            'charset' => env('DB_CHARSET', 'utf8mb4'),
            'collation' => env('DB_COLLATION', 'utf8mb4_unicode_ci'),
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
                PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => env('MYSQL_ATTR_SSL_CA') ? true : null,
            ], fn ($v) => $v !== null) : [],
        ],

        // Solo master: migraciones y tareas que deban leer y escribir en el master.
        'mariadb_rw' => [
            'driver' => 'mariadb',
            'host' => env('DB_WRITE_HOST', env('DB_HOST', '127.0.0.1')),
            'port' => env('DB_PORT', '3306'),
            'database' => env('DB_DATABASE', 'laravel'),
            'username' => env('DB_USERNAME', 'root'),
            'password' => env('DB_PASSWORD', ''),
            'charset' => env('DB_CHARSET', 'utf8mb4'),
            'collation' => env('DB_COLLATION', 'utf8mb4_unicode_ci'),
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
            'options' => extension_loaded('pdo_mysql') ? array_filter([
                PDO::MYSQL_ATTR_SSL_CA => env('MYSQL_ATTR_SSL_CA'),
                PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => env('MYSQL_ATTR_SSL_CA') ? true : null,
            ], fn ($v) => $v !== null) : [],
        ],

    ],

    // Tabla donde Laravel registra las migraciones ya ejecutadas.
    'migrations' => [
        'table' => 'migrations',
        'update_date_on_publish' => true,
    ],

];
