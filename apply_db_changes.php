<?php

require_once __DIR__ . '/config/db.php';

try {
    $pdo = Database::getInstance()->getConnection();

    $sql = file_get_contents(__DIR__ . '/database.sql');

    if ($sql === false) {
        throw new Exception("Could not read database.sql file.");
    }

    $pdo->exec($sql);
    echo "Database schema updated successfully.\n";
} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage() . "\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

?>