<?php
// =========================================
// Authentication Routes
// =========================================
$router->get('/auth/login',    'AuthController@loginPage');
$router->post('/auth/login',   'AuthController@login');
$router->get('/auth/register', 'AuthController@registerPage');
$router->post('/auth/register','AuthController@register');
$router->get('/auth/logout',   'AuthController@logout');

// =========================================
// Dashboard Routes
// =========================================
$router->get('/',              'DashboardController@index');
$router->get('/dashboard',     'DashboardController@index');

// =========================================
// Facility Routes
// =========================================
// $router->get('/facilities',           'FacilityController@index');
// $router->get('/facilities/{id}',      'FacilityController@details');
// $router->get('/facilities/create',    'FacilityController@createPage');
// $router->post('/facilities/create',   'FacilityController@create');
// $router->get('/facilities/{id}/edit', 'FacilityController@editPage');
// $router->post('/facilities/{id}/edit','FacilityController@update');
// $router->post('/facilities/{id}/delete','FacilityController@delete');

// Facility Routes
$router->get('/facilities',           'FacilityController@index');

$router->get('/facilities/create',    'FacilityController@createPage');
$router->post('/facilities/create',   'FacilityController@create');

$router->get('/facilities/{id}/edit', 'FacilityController@editPage');
$router->post('/facilities/{id}/edit','FacilityController@update');

$router->post('/facilities/{id}/delete','FacilityController@delete');

$router->get('/facilities/{id}',      'FacilityController@details');

// =========================================
// Reservation Routes
// =========================================
$router->get('/reservations',              'ReservationController@list');
$router->get('/reservations/create',       'ReservationController@createPage');
$router->post('/reservations/create',      'ReservationController@create');
$router->get('/reservations/calendar',     'ReservationController@calendar');
$router->get('/reservations/history',      'ReservationController@history');
$router->post('/reservations/{id}/cancel', 'ReservationController@cancel');
$router->get('/reservations/availability', 'ReservationController@checkAvailability');

// =========================================
// Admin Routes
// =========================================
$router->get('/admin/approvals',              'ApprovalController@index');
$router->post('/admin/approvals/{id}/decide', 'ApprovalController@decide');
$router->get('/admin/users',                  'AdminController@users');
$router->post('/admin/users/{id}/update',     'AdminController@updateUser');
$router->post('/admin/users/{id}/delete',     'AdminController@deleteUser');
$router->get('/admin/reports',                'AdminController@reports');

// =========================================
// Notification Routes
// =========================================
$router->get('/notifications',             'NotificationController@index');
$router->post('/notifications/{id}/read',  'NotificationController@markRead');
$router->post('/notifications/read-all',   'NotificationController@markAllRead');
$router->get('/notifications/unread-count','NotificationController@unreadCount');
