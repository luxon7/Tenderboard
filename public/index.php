<?php

declare(strict_types=1);

$dsn = sprintf(
    'mysql:host=%s;dbname=%s;charset=utf8mb4',
    getenv('DB_HOST'),
    getenv('DB_NAME')
);

try {
    $pdo = new PDO($dsn, getenv('DB_USER'), getenv('DB_PASSWORD'), [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    $mysqlVersion = $pdo->query('SELECT VERSION()')->fetchColumn();
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Baza trenutno nije dostupna.');
}
?>
<!DOCTYPE html>
<html lang="sr-Latn">
<head>
    <meta charset="utf-8">
    <title>TenderBoard</title>
</head>
<body>
    <h1>TenderBoard radi</h1>
    <p>PHP: <?= htmlspecialchars(PHP_VERSION) ?></p>
    <p>MySQL: <?= htmlspecialchars($mysqlVersion) ?></p>
</body>
</html>