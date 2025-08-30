<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// --- RUTA PRINCIPAL ---
$routes->get('/', 'AlumnoController::index');

// --- RUTAS PARA ALUMNOS (ORGANIZADAS EN UN GRUPO) ---
$routes->group('alumnos', function ($routes) {
    // Rutas para el CRUD de Alumnos
    $routes->get('/', 'AlumnoController::index');
    $routes->get('create', 'AlumnoController::create');
    $routes->post('store', 'AlumnoController::store');
    $routes->get('edit/(:num)', 'AlumnoController::edit/$1');
    $routes->post('update/(:num)', 'AlumnoController::update/$1');
    $routes->get('delete/(:num)', 'AlumnoController::delete/$1');
    
    // Rutas para la funcionalidad de Asignar y Ver
    $routes->get('cursosParaAsignar/(:num)', 'AlumnoController::getCursosParaAsignar/$1');
    $routes->post('guardarAsignacion', 'AlumnoController::guardarAsignacion');
    $routes->get('cursosAsignados/(:num)', 'AlumnoController::getCursosAsignados/$1');
});

// --- RUTAS PARA CURSOS (ORGANIZADAS EN UN GRUPO) ---
$routes->group('cursos', function ($routes) {
    $routes->get('/', 'CursoController::index');
    $routes->get('new', 'CursoController::new');
    $routes->post('create', 'CursoController::create');
    $routes->get('edit/(:num)', 'CursoController::edit/$1');
    $routes->post('update/(:num)', 'CursoController::update/$1');
    $routes->get('delete/(:num)', 'CursoController::delete/$1');
});