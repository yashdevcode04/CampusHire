
<?php
require_once __DIR__ . '/config.php';

try {
    echo "Database connected successfully!";

    $stmt = $pdo->query("SHOW TABLES");

    echo "<h3>Database Tables:</h3>";

    foreach ($stmt as $row) {
        echo htmlspecialchars($row[0]) . "<br>";
    }
} catch (PDOException $e) {
    echo "Database query error: " .
         htmlspecialchars($e->getMessage());
}
