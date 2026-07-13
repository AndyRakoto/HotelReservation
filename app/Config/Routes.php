<?php

use App\Controllers\Home;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// page home
// $routes->get('/','Home::index');

// page inscription
// $routes->get('/incription','inscription::inscri' , ['as'=> 'vers_inscription']);

// page de room admin employe


//partie ajout chambre

$routes ->group('admin',function($routes){
    $routes->get('rooms','Admin\RoomController::index', ['as' => 'vers_index_rooms']);
    $routes->get('rooms/create','Admin\RoomController::create'); 
    $routes->post('rooms/store','Admin\RoomController::store');  

    //nouvelle routes 
    $routes->get('rooms/edit/(:num)','Admin\RoomController::edit/$1');
    $routes->post('rooms/update/(:num)','Admin\RoomController::update/$1');
    $routes->get('rooms/delete/(:num)','Admin\RoomController::delete/$1');

    //Dashboard
    $routes->get('dashboard','Admin\DashboardController::index',['as' => 'vers_admin_dashboard']);

    //reservation
    $routes->get('reservations', 'Admin\ReservationController::index');
    //payement
    $routes->post('reservations/confirm/(:num)', 'Admin\ReservationController::confirm/$1');

    //refus reservation
    $routes->post('reservations/refuse/(:num)','Admin\ReservationController::refuse/$1');




    $routes->get('reserver/(:num)', 'ReservationController::create/$1');
    $routes->post('reserver', 'ReservationController::store');
    $routes->post('reservations/cancel/(:num)', 'ReservationController::cancel/$1');

});

// cote client
$routes->get('rooms','RoomsController::index');

//Menu Accuil
$routes->get('/','HomeController::index');

//affichage chambre 
$routes->get('rooms/(:num)','RoomsController::show/$1');

//client inscription & login 
$routes->get('/login','AuthController::login');
$routes->post('login', 'AuthController::attemptLogin');

$routes->get('inscription','AuthController::inscrire');
$routes->post('inscription','AuthController::attemptinscrire');

$routes->get('logout','AuthController::logout');

//info client 
// $routes->get('mon-compte', 'ClientController::account', ['filter' => 'clientAuth']);
$routes->get('mon-compte', 'AuthController::account');

//reservation
$routes->get('reserver/(:num)', 'ReservationController::create/$1');
$routes->post('reserver', 'ReservationController::store');

//Permet a l'admin de changer le status du payement client
$routes->post('reservations/update-payment/(:num)', 'Admin\ReservationController::updatePayment/$1');

//cancel
$routes->post('reservations/cancel/(:num)', 'ReservationController::cancel/$1');






















