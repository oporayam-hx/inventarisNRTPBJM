<?php
echo "PHP Version: " . PHP_VERSION . "\n";
echo "Loaded Extensions: \n";
print_r(get_loaded_extensions());
if (extension_loaded('pdo_mysql')) {
    echo "pdo_mysql is LOADED\n";
} else {
    echo "pdo_mysql is NOT loaded\n";
}
try {
    $pdo = new PDO("mysql:host=127.0.0.1", "root", "root");
    echo "Connection successful!\n";
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage() . "\n";
}
