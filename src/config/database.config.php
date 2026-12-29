<?php

declare(strict_types=1);

use Tempest\Database\Config\MysqlConfig;

return new MysqlConfig(
    host: getenv('DB_HOST') ?: '127.0.0.1',
    port: (string) (getenv('DB_PORT') ?: '3306'),
    username: getenv('DB_USER') ?: 'root',
    password: getenv('DB_PASSWORD') ?: '',
    database: getenv('DB_NAME') ?: 'test',
);
