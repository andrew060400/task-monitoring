<?php
$file = 'c:/xampp/htdocs/task-monitoring/backend-ci/insert_tasks.sql';
$lines = file($file);
for ($i = 4495; $i < 4505; $i++) {
    echo ($i+1) . ": " . $lines[$i];
}
