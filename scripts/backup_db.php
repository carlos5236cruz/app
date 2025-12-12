<?php
// Simple backup script: php scripts/backup_db.php > /path/secure/backup.sql
$host = getenv('DB_HOST') ?: 'localhost';
$db   = getenv('DB_NAME') ?: 'tec_pk';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: '';
$cmd = sprintf('mysqldump -h%s -u%s %s %s', escapeshellarg($host), escapeshellarg($user), $pass ? '-p'.escapeshellarg($pass) : '', escapeshellarg($db));
passthru($cmd);
