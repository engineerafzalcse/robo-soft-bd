<?php

use CodeIgniter\Router\RouteCollection;


use App\Controllers\Test;
use App\Controllers\Home;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', [Home::class, 'index'], ['as' => 'home.page']);

// Contact Route Section
$routes->get('contact', [Home::class, 'contact'], ['as' => 'contact.page']);
// Slider Route Section
$routes->get('about', [Home::class, 'about'], ['as' => 'about.page']);
$routes->get('faq', [Home::class, 'faq'], ['as' => 'faq.page']);
$routes->get('blog', [Home::class, 'blog'], ['as' => 'blog.page']);
$routes->get('domain-hosting', [Home::class, 'domainHosting'], ['as' => 'domain_hosting.page']);
$routes->get('project', [Home::class, 'project'], ['as' => 'project.page']);








// Admin Route Section
use App\Controllers\Admin\HomeController;
use App\Controllers\Admin\SliderController;

$routes->get('admin-deshboard', [HomeController::class, 'Deshboard']);
$routes->get('/admin-login', [HomeController::class, 'Admin_Login']);

// Slider Route Section
$routes->get('slider-view', [SliderController::class, 'index'], ['as' => 'slider.view']);
$routes->get('slider-create', [SliderController::class, 'create'], ['as' => 'slider.create']);
$routes->post('slider-store', [SliderController::class, 'store'], ['as' => 'slider.store']);
$routes->get('slider-edit(:num)', [SliderController::class, 'edit'], ['as' => 'slider.edit']);
$routes->post('slider-update(:num)', [SliderController::class, 'update'], ['as' => 'slider.update']);
$routes->get('slider-delete(:num)', [SliderController::class, 'delete'], ['as' => 'slider.delete']);
