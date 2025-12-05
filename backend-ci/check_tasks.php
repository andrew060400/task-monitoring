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

// Check tasks table
$sql = "SELECT count(*) as count FROM tasks";
$result = $mysqli->query($sql);
$row = $result->fetch_assoc();
echo "Total tasks: " . $row['count'] . "\n";

// Check task_assignments table
$sql = "SELECT count(*) as count FROM task_assignments";
$result = $mysqli->query($sql);
$row = $result->fetch_assoc();
echo "Total task_assignments: " . $row['count'] . "\n";

// Check distribution in task_assignments
$sql = "SELECT u.name, count(*) as count 
        FROM task_assignments ta
        JOIN users u ON ta.user_id = u.id
        GROUP BY u.name
        ORDER BY count DESC";
$result = $mysqli->query($sql);

echo "Task Assignment Distribution:\n";
echo str_pad("User", 40) . "Count\n";
echo str_repeat("-", 50) . "\n";
while($row = $result->fetch_assoc()) {
    echo str_pad(substr($row["name"], 0, 38), 40) . $row["count"] . "\n";
}

// Check tasks programmer_id distribution
$sql = "SELECT p.name, count(*) as count 
        FROM tasks t
        JOIN programmers p ON t.programmer_id = p.id
        GROUP BY p.name
        ORDER BY count DESC";
$result = $mysqli->query($sql);

echo "\nTasks Programmer Distribution:\n";
echo str_pad("Programmer", 40) . "Count\n";
echo str_repeat("-", 50) . "\n";
while($row = $result->fetch_assoc()) {
    echo str_pad(substr($row["name"], 0, 38), 40) . $row["count"] . "\n";
}

$mysqli->close();
