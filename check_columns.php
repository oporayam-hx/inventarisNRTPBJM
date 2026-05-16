<?php
try {
    $pdo = new PDO("mysql:host=127.0.0.1;dbname=inventaris", "root", "");
    $stmt = $pdo->query("DESCRIBE users");
    echo "Columns in 'users':\n";
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "- " . $row['Field'] . " (" . $row['Type'] . ")\n";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
