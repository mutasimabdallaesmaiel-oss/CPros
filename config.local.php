<?php
/**
 * LOCAL settings for WAMP. This file is git-ignored - never commit it.
 * DB_PASS must match the password in local-setup/mysql-wamp/01-create-database-and-user.sql.
 *
 * DB_PORT: WAMP runs MySQL and MariaDB side by side. The default one uses 3306;
 * the other uses 3307 (MariaDB) or 3308 (MySQL). Check yours in phpMyAdmin
 * (http://localhost/phpmyadmin): the top bar shows e.g. "Server: MySQL:3306".
 */
return [
    'DB_HOST' => '127.0.0.1',
    'DB_PORT' => '3306',
    'DB_NAME' => 'cloudpros',
    'DB_USER' => 'cloudpros_web',
    'DB_PASS' => 'LocalOnly-ChangeMe-2026',
];
