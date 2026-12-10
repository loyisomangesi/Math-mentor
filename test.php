<?php
require_once 'config.php';

echo "<h1>MathMentor Test</h1>";

$conn = getConnection();
echo "<p style='color:green'>✅ Database connected successfully!</p>";

$result = $conn->query("SHOW TABLES");
echo "<h3>Tables in database:</h3><ul>";
while ($row = $result->fetch_array()) {
    echo "<li>" . $row[0] . "</li>";
}
echo "</ul>";

$conn->close();
?>