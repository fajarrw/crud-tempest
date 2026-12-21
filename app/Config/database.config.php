<?php

use Tempest\Database\Config\MysqlConfig;

return new MysqlConfig(
    host: getenv('DB_HOST') ?: throw new RuntimeException('DB_HOST is not set'),
    port: (int) (getenv('DB_PORT') ?: throw new RuntimeException('DB_PORT is not set')),
    username: getenv('DB_USER') ?: throw new RuntimeException('DB_USER is not set'),
    password: getenv('DB_PASSWORD') ?: throw new RuntimeException('DB_PASSWORD is not set'),
    database: getenv('DB_NAME') ?: throw new RuntimeException('DB_NAME is not set'),
);
