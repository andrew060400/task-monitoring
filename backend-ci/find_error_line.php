<?php
$file = 'c:/xampp/htdocs/task-monitoring/backend-ci/insert_tasks.sql';
$handle = fopen($file, "r");
$lineNum = 0;
while (($line = fgets($handle)) !== false) {
    $lineNum++;
    if (strpos($line, "Menambahkan Checkbox") !== false) {
        echo "$lineNum: $line";
    }
}
fclose($handle);
