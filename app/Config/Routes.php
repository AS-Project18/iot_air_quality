<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Auth::login');
$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::processLogin');
$routes->get('/logout', 'Auth::logout');
$routes->get('/dashboard', 'Dashboard::index', ['filter' => 'auth']);
$routes->get('/readings/history', 'Reading::history', ['filter' => 'auth']);
$routes->get('/predictions', 'Prediction::index', ['filter' => 'auth']);
$routes->get('/alerts', 'Alert::index', ['filter' => 'auth']);
$routes->get('/devices', 'Device::index', ['filter' => 'auth']);
$routes->get('/reports', 'Report::index', ['filter' => 'auth']);
$routes->post('api/iot/readings', 'Api\IoTController::storeReading', ['filter' => 'apiKey']);
$routes->get('api/readings/latest', 'Api\ReadingApiController::latest');
$routes->get('api/readings/history', 'Api\ReadingApiController::history');
$routes->get('api/readings/recent', 'Api\ReadingApiController::recent');
$routes->get('api/predictions/latest', 'Api\PredictionApiController::latest');
$routes->post('api/predictions/generate', 'Api\PredictionApiController::generate');
$routes->get('api/alerts', 'Api\AlertApiController::index');
$routes->post('api/alerts/mark-read/(:num)', 'Api\AlertApiController::markRead/$1');
$routes->post('api/alerts/mark-all-read', 'Api\AlertApiController::markAllRead');
$routes->get('api/devices/status', 'Api\DeviceApiController::status');
