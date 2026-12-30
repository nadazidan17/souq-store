<?php
declare(strict_types=1);

/**
 * Creates the database and loads schema.sql + seed.sql.
 *
 *   php tools/setup.php          create and load (drops existing tables)
 *   php tools/setup.php --fresh  same thing, kept as a readable flag
 */

use App\Core\Database;

if (!function_exists('split_sql')) {
function split_sql(string $sql): array
{
    $lines = preg_split('/\R/', $sql) ?: [];
    $clean = [];
    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed === '' || str_starts_with($trimmed, '--')) {
            continue;
        }
        if (stripos($trimmed, 'CREATE DATABASE') === 0 || stripos($trimmed, 'USE ') === 0) {
            continue;
        }
        $clean[] = $line;
    }

    $statements = [];
    foreach (explode(';', implode("\n", $clean)) as $chunk) {
        $chunk = trim($chunk);
        if ($chunk !== '') {
            $statements[] = $chunk;
        }
    }

    return $statements;
}
}

require_once dirname(__DIR__) . '/app/bootstrap.php';

$db = Database::config();

Database::server()->exec(sprintf(
    'CREATE DATABASE IF NOT EXISTS `%s` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci',
    str_replace('`', '', $db['name'])
));

$pdo = Database::pdo();

foreach (['schema.sql', 'seed.sql'] as $file) {
    $sql = file_get_contents(dirname(__DIR__) . '/database/' . $file);
    if ($sql === false) {
        fwrite(STDERR, "Cannot read database/$file\n");
        exit(1);
    }

    $statements = 0;
    foreach (split_sql($sql) as $statement) {
        $pdo->exec($statement);
        $statements++;
    }

    printf("%-12s %d statements\n", $file, $statements);
}

printf(
    "Ready. %d products, %d categories, %d users in `%s`.\n",
    (int) Database::value('SELECT COUNT(*) FROM products'),
    (int) Database::value('SELECT COUNT(*) FROM categories'),
    (int) Database::value('SELECT COUNT(*) FROM users'),
    $db['name']
);

/** Split a .sql file into statements, ignoring comments and the CREATE/USE header. */
