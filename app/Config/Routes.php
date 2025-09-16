<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/login', 'Login::index');
$routes->post('/login/auth', 'Login::auth');
$routes->get('/logout', 'Login::logout');

$routes->group('admin', ['filter' => 'auth:admin'], function($routes){
    $routes->get('/', 'Admin::index');
    $routes->get('courses', 'Courses::index');
    $routes->get('courses/inputcourses', 'Courses::inputcourses');
    $routes->post('courses/store', 'Courses::storecourses');
    $routes->get('courses/edit/(:segment)', 'Courses::editcourses/$1');
    $routes->post('courses/update/(:segment)', 'Courses::update');
    $routes->get('courses/deletecourses/(:segment)', 'Courses::deletecourses/$1');
    $routes->get('students', 'AdminMahasiswa::index');
    $routes->get('students/input', 'AdminMahasiswa::input');
    $routes->post('students/store', 'AdminMahasiswa::store');
    $routes->get('students/details/(:segment)', 'AdminMahasiswa::details/$1');
    $routes->get('students/edit/(:segment)', 'AdminMahasiswa::edit/$1');
    $routes->post('students/update/(:segment)', 'AdminMahasiswa::update/$1');
    $routes->get('students/delete/(:segment)', 'AdminMahasiswa::delete/$1');
});

$routes->group('user', ['filter' => 'auth:user'], function($routes){
    $routes->get('/', 'User::index');
    $routes->get('courses', 'User::courses');
    $routes->get('enroll/(:num)', 'User::enroll/$1');
    $routes->get('mycourses', 'User::myCourses');
});
