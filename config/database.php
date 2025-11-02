<?php

return [
    "default" => env("DB_CONNECTION", "mysql"),
    
    "connections" => [
        "mysql" => [
            "driver" => "mysql",
            "host" => env("DB_HOST", "127.0.0.1"),
            "port" => 3307,
            "database" => "news_app",
            "username" => "root",
            "password" => "password",
            "charset" => "utf8mb4",
            "collation" => "utf8mb4_unicode_ci",
        ],
    ],
];
