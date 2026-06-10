<?php

use CodeIgniter\Router\RouteCollection;

/**
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 * Sistem Monitoring Kualitas Udara Indoor Berbasis IoT
 * 
 * Route ini mendefinisikan semua endpoint untuk:
 * - Authentication (Login/Logout)
 * - Dashboard & Web Interface
 * - REST API untuk IoT Device
 * - REST API untuk Data Readings, Predictions, Alerts, Devices
 * 
 * @var RouteCollection $routes
 */

/*
 * --------------------------------------------------------------------
 * Public Routes (No Authentication Required)
 * --------------------------------------------------------------------
 */
$routes->get('/', 'Auth::login');
$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::processLogin');
$routes->get('/logout', 'Auth::logout');

/*
 * --------------------------------------------------------------------
 * Protected Web Routes (Authentication Required)
 * --------------------------------------------------------------------
 * Semua route di bawah ini memerlukan login sebagai admin
 */
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    // Dashboard
    $routes->get('/dashboard', 'Dashboard::index');

    // Sensor Readings Management
    $routes->get('/readings/history', 'Reading::history');

    // Predictions Management
    $routes->get('/predictions', 'Prediction::index');

    // Alerts Management
    $routes->get('/alerts', 'Alert::index');

    // Devices Management
    $routes->get('/devices', 'Device::index');

    // Reports Management
    $routes->get('/reports', 'Report::index');
});

/*
 * --------------------------------------------------------------------
 * API Routes
 * --------------------------------------------------------------------
 * REST API endpoints untuk komunikasi dengan ESP32 dan frontend
 */
$routes->group('api', static function ($routes) {

    /*
     * IoT Device API (Requires API Key)
     * Endpoint untuk menerima data dari perangkat ESP32
     */
    $routes->post('iot/readings', 'Api\IoTController::storeReading', ['filter' => 'apiKey']);

    /*
     * Sensor Readings API
     * Endpoint untuk mengambil data pembacaan sensor
     */
    $routes->group('readings', static function ($routes) {
        $routes->get('latest', 'Api\ReadingApiController::latest');
        $routes->get('recent', 'Api\ReadingApiController::recent');
        $routes->get('history', 'Api\ReadingApiController::history');
    });

    /*
     * Predictions API
     * Endpoint untuk data prediksi kualitas udara
     */
    $routes->group('predictions', static function ($routes) {
        $routes->get('latest', 'Api\PredictionApiController::latest');
        $routes->post('generate', 'Api\PredictionApiController::generate');
    });

    /*
     * Alerts API
     * Endpoint untuk manajemen alert/notifikasi
     */
    $routes->group('alerts', static function ($routes) {
        $routes->get('/', 'Api\AlertApiController::index');
        $routes->post('mark-read/(:num)', 'Api\AlertApiController::markRead/$1');
        $routes->post('mark-all-read', 'Api\AlertApiController::markAllRead');
    });

    /*
     * Devices API
     * Endpoint untuk status dan manajemen perangkat
     */
    $routes->group('devices', static function ($routes) {
        $routes->get('status', 'Api\DeviceApiController::status');
    });
});
