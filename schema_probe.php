<?php
try {
    $pdo = new PDO(
        'mysql:host=127.0.0.1;port=3306;dbname=db_produkrakyat;charset=utf8mb4',
        'root',
        '',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    echo "CONNECTED db_produkrakyat\n";
    foreach ($pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN) as $table) {
        echo "TABLE {$table}\n";
        if ($table === 'users') {
            foreach ($pdo->query('DESCRIBE `users`')->fetchAll(PDO::FETCH_ASSOC) as $column) {
                echo $column['Field'] . ' ' . $column['Type'] . ' NULL=' . $column['Null'] . ' KEY=' . $column['Key'] . PHP_EOL;
            }
        }
    }
} catch (Throwable $exception) {
    fwrite(STDERR, get_class($exception) . ': ' . $exception->getMessage() . PHP_EOL);
    exit(1);
}
