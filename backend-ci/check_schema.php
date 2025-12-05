<?php
$hostname = 'localhost';
$username = 'root';
$password = '';
$database = 'task_monitoring_ci';
$mysqli = new mysqli($hostname, $username, $password, $database);
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}
$result = $mysqli->query("DESCRIBE tasks");
while($row = $result->fetch_assoc()) {
    echo $row['Field'] . "\n";
}
