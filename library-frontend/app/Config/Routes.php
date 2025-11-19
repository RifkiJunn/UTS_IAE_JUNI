<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Book');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();

// Book Routes
$routes->get('/', 'Book::index');
$routes->get('books', 'Book::index');
$routes->get('books/create', 'Book::create');
$routes->post('books/store', 'Book::store');
$routes->get('books/edit/(:num)', 'Book::edit/$1');
$routes->post('books/update/(:num)', 'Book::update/$1');
$routes->get('books/delete/(:num)', 'Book::delete/$1');