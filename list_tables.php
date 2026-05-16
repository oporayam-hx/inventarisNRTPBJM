<?php
try {
    $pdo = new PDO("mysql:host=127.0.0.1;dbname=inventaris", "root", "");
    $stmt = $pdo->query("SHOW TABLES");
    echo "Tables in 'inventaris':\n";
    while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
        echo "- " . $row[0] . "\n";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
