<?php
/**
 * index.php  —  Front controller
 * -------------------------------
 * Single entry point. A tiny router maps the ?r= parameter to a
 * controller action. Run with:
 *
 *     php -S localhost:8000 -t public
 *
 * then open http://localhost:8000
 */

declare(strict_types=1);

session_start();

require __DIR__ . '/../src/helpers.php';
require __DIR__ . '/../src/Database.php';
require __DIR__ . '/../src/Notifier.php';
require __DIR__ . '/../src/controllers/DashboardController.php';
require __DIR__ . '/../src/controllers/ClientController.php';
require __DIR__ . '/../src/controllers/InvoiceController.php';

// Route table: "route" => [Controller, method]
$routes = [
    'dashboard'       => [DashboardController::class, 'index'],
    'clients'         => [ClientController::class, 'index'],
    'clients.create'  => [ClientController::class, 'create'],
    'clients.store'   => [ClientController::class, 'store'],
    'clients.edit'    => [ClientController::class, 'edit'],
    'clients.update'  => [ClientController::class, 'update'],
    'clients.delete'  => [ClientController::class, 'delete'],
    'invoices'        => [InvoiceController::class, 'index'],
    'invoices.create' => [InvoiceController::class, 'create'],
    'invoices.store'  => [InvoiceController::class, 'store'],
    'invoices.pay'    => [InvoiceController::class, 'pay'],
    'invoices.delete' => [InvoiceController::class, 'delete'],
    'invoices.notify' => [InvoiceController::class, 'notify'],
];

$route = $_GET['r'] ?? 'dashboard';

if (!isset($routes[$route])) {
    http_response_code(404);
    exit('Page not found.');
}

[$controller, $method] = $routes[$route];
$controller::$method();
