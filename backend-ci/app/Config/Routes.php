<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Dashboard::index', ['filter' => 'auth']);
$routes->get('dashboard', 'Dashboard::index', ['filter' => 'auth']);
$routes->get('login', 'AuthPage::login');

// API Routes
$routes->group('api', static function (RouteCollection $routes) {
    // Auth routes
    $routes->post('login', 'Api\AuthController::login');
    $routes->post('logout', 'Api\AuthController::logout', ['filter' => 'auth']);
    $routes->get('check-auth', 'Api\AuthController::check', ['filter' => 'auth']);

    // Programmers routes
    $routes->get('programmers', 'Api\ProgrammerController::index', ['filter' => 'auth']);
    $routes->post('programmers', 'Api\ProgrammerController::create', ['filter' => 'auth']);

    // QC Personnel routes
    $routes->get('qc-personnel', 'Api\QCPersonnelController::index', ['filter' => 'auth']);
    $routes->post('qc-personnel', 'Api\QCPersonnelController::create', ['filter' => 'auth']);

    // Tasks routes
    $routes->get('tasks', 'Api\TaskController::index', ['filter' => 'auth']);
    $routes->post('tasks', 'Api\TaskController::create', ['filter' => 'auth']);
    $routes->post('tasks/bulk-create', 'Api\TaskController::bulkCreate', ['filter' => 'auth']);
    $routes->put('tasks/(:num)', 'Api\TaskController::update/$1', ['filter' => 'auth']);
    $routes->delete('tasks/(:num)', 'Api\TaskController::delete/$1', ['filter' => 'auth']);

    // Master Tasks routes
    $routes->get('master-tasks', 'Api\MasterTaskController::index', ['filter' => 'auth']);
    $routes->post('master-tasks', 'Api\MasterTaskController::create', ['filter' => 'auth']);
    $routes->get('master-tasks/template', 'Api\MasterTaskController::downloadTemplate', ['filter' => 'auth']);
    $routes->put('master-tasks/(:num)', 'Api\MasterTaskController::update/$1', ['filter' => 'auth']);
    $routes->delete('master-tasks/(:num)', 'Api\MasterTaskController::delete/$1', ['filter' => 'auth']);
    $routes->post('upload-master-tasks', 'Api\MasterTaskController::upload', ['filter' => 'auth']);
    $routes->get('download-template', 'Api\MasterTaskController::downloadTemplate', ['filter' => 'auth']);

    // Task Status routes
    $routes->post('update-task-status', 'Api\TaskController::updateStatus', ['filter' => 'auth']);

    // Plan Alokasi routes
    $routes->get('plan-alokasi', 'Api\PlanAlokasiController::index', ['filter' => 'auth']);
    $routes->post('plan-alokasi', 'Api\PlanAlokasiController::create', ['filter' => 'auth']);
    $routes->delete('plan-alokasi', 'Api\PlanAlokasiController::delete', ['filter' => 'auth']);

    // Assignment routes
    $routes->get('programmer-qc-assignments', 'Api\AssignmentController::getProgrammerQc', ['filter' => 'auth']);
    $routes->post('programmer-qc-assignments', 'Api\AssignmentController::createProgrammerQc', ['filter' => 'auth']);
    $routes->delete('programmer-qc-assignments', 'Api\AssignmentController::deleteProgrammerQc', ['filter' => 'auth']);
    
    $routes->get('master-task-assignments', 'Api\AssignmentController::getMasterTask', ['filter' => 'auth']);
    $routes->post('master-task-assignments', 'Api\AssignmentController::createMasterTask', ['filter' => 'auth']);
    $routes->delete('master-task-assignments', 'Api\AssignmentController::deleteMasterTask', ['filter' => 'auth']);

    // Dashboard routes
    $routes->get('admin-dashboard', 'Api\DashboardController::admin', ['filter' => 'auth']);

    // User Management routes
    $routes->get('users', 'Api\UserController::index', ['filter' => 'auth']);
    $routes->post('users', 'Api\UserController::create', ['filter' => 'auth']);
    $routes->put('users/(:num)', 'Api\UserController::update/$1', ['filter' => 'auth']);
    $routes->delete('users/(:num)', 'Api\UserController::delete/$1', ['filter' => 'auth']);
});
