<?php
// Load CodeIgniter framework
require 'app/Config/Paths.php';
$paths = new Config\Paths();
require 'system/bootstrap.php';

use App\Models\UserModel;

$userModel = new \App\Models\UserModel();
$users = $userModel->whereIn('username', ['Cakra', 'Richard'])->orWhereIn('name', ['Cakra', 'Richard'])->findAll();

foreach ($users as $user) {
    echo "User: " . $user['username'] . " (Name: " . $user['name'] . ") - ID: " . $user['id'] . "\n";
}
