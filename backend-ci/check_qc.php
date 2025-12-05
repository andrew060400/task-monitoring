<?php

$hostname = 'localhost';
$username = 'root';
$password = '';
$database = 'task_monitoring_ci';

$mysqli = new mysqli($hostname, $username, $password, $database);

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

echo "Connected successfully to $database\n";

$sql = "SELECT * FROM qc_personnel LIMIT 20";
$result = $mysqli->query($sql);

if ($result->num_rows > 0) {
    echo "QC Personnel:\n";
    echo str_pad("ID", 5) . str_pad("Name", 30) . str_pad("Email", 40) . "\n";
    echo str_repeat("-", 75) . "\n";
    while($row = $result->fetch_assoc()) {
        echo str_pad($row["id"], 5) . str_pad($row["name"], 30) . str_pad($row["email"], 40) . "\n";
    }
} else {
    echo "0 results";
}

$mysqli->close();
