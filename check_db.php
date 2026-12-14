<?php
try {
    $db = new PDO("mysql:host=localhost;dbname=griyagatanew", "root", "");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== PROPERTI TABLE COUNT ===\n";
    $count = $db->query("SELECT COUNT(*) FROM properti")->fetchColumn();
    echo "Total rows: $count\n";
    
    echo "\n=== PROPERTI TABLE SCHEMA ===\n";
    $stmt = $db->query("DESCRIBE properti");
    $cols = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($cols as $col) {
        echo "- {$col['Field']} ({$col['Type']})\n";
    }
    
    if ($count > 0) {
        echo "\n=== SAMPLE ROW ===\n";
        $row = $db->query("SELECT * FROM properti LIMIT 1")->fetch(PDO::FETCH_ASSOC);
        print_r($row);
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

