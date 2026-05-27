<?php
$query = "SELECT * FROM products;";
$db = new SQLite3('database/database.sqlite');
$results = $db->query($query);
$count = 0;
while ($row = $results->fetchArray()) {
    $count++;
}
echo "Total count: " . $count . "\n";
