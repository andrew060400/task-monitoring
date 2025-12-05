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

// Check distribution of assignments by programmer
$sql = "SELECT p.name, count(*) as count 
        FROM master_task_assignments mta
        JOIN programmers p ON mta.programmer_id = p.id
        GROUP BY p.name
        ORDER BY count DESC";

$result = $mysqli->query($sql);

echo "Assignment Distribution:\n";
echo str_pad("Programmer", 40) . "Count\n";
echo str_repeat("-", 50) . "\n";
while($row = $result->fetch_assoc()) {
    echo str_pad(substr($row["name"], 0, 38), 40) . $row["count"] . "\n";
}

// Check a few master tasks to see what's in the PIC columns
$sql = "SELECT task_code, 
        pic_step1_ui_opai, pic_step1_ui_prog,
        pic_step2_ux_opai, pic_step2_ux_prog,
        pic_step3_api_opai, pic_step3_api_prog
        FROM master_tasks 
        LIMIT 10";

$result = $mysqli->query($sql);
echo "\nMaster Task PIC Data (First 10):\n";
while($row = $result->fetch_assoc()) {
    echo "Task: " . $row['task_code'] . "\n";
    echo "  UI OpAI: " . $row['pic_step1_ui_opai'] . " | UI Prog: " . $row['pic_step1_ui_prog'] . "\n";
    echo "  UX OpAI: " . $row['pic_step2_ux_opai'] . " | UX Prog: " . $row['pic_step2_ux_prog'] . "\n";
    echo "  API OpAI: " . $row['pic_step3_api_opai'] . " | API Prog: " . $row['pic_step3_api_prog'] . "\n";
}

$mysqli->close();
