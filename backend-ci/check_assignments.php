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

$sql = "SELECT count(*) as count FROM master_task_assignments";
$result = $mysqli->query($sql);
$row = $result->fetch_assoc();
echo "Total assignments: " . $row['count'] . "\n";

$sql = "SELECT mta.id, mt.task_code, p.name as programmer, q.name as qc 
        FROM master_task_assignments mta
        JOIN master_tasks mt ON mta.master_task_id = mt.id
        JOIN programmers p ON mta.programmer_id = p.id
        JOIN qc_personnel q ON mta.qc_id = q.id
        WHERE q.name REGEXP '^[0-9]+$'";
$result = $mysqli->query($sql);
$row = $result->fetch_assoc();
echo "Assignments with numeric QC: " . $result->num_rows . " (Wait, this is wrong query for count)\n";

$sql = "SELECT count(*) as count 
        FROM master_task_assignments mta
        JOIN qc_personnel q ON mta.qc_id = q.id
        WHERE q.name REGEXP '^[0-9]+$'";
$result = $mysqli->query($sql);
$row = $result->fetch_assoc();
echo "Assignments with numeric QC: " . $row['count'] . "\n";

$sql = "SELECT mta.id, mt.task_code, p.name as programmer, q.name as qc 
        FROM master_task_assignments mta
        JOIN master_tasks mt ON mta.master_task_id = mt.id
        JOIN programmers p ON mta.programmer_id = p.id
        JOIN qc_personnel q ON mta.qc_id = q.id
        WHERE q.name REGEXP '^[0-9]+$'
        LIMIT 10";

$result = $mysqli->query($sql);

if ($result->num_rows > 0) {
    echo "Assignments:\n";
    echo str_pad("Task Code", 20) . str_pad("Programmer", 40) . str_pad("QC", 40) . "\n";
    echo str_repeat("-", 100) . "\n";
    while($row = $result->fetch_assoc()) {
        echo str_pad($row["task_code"], 20) . str_pad(substr($row["programmer"], 0, 38), 40) . str_pad(substr($row["qc"], 0, 38), 40) . "\n";
    }
} else {
    echo "0 results";
}

$mysqli->close();
