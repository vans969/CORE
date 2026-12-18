<?php

namespace Config;

use CodeIgniter\Router\RouteCollection;
use Config\Services;

/**
 * @var RouteCollection $routes
 */



// Create a new instance of our RouteCollection class.
$routes = Services::routes();

// Load the system's routing file first, so that the app and ENVIRONMENT
// can override as needed.
if (file_exists(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();

$routes->setAutoRoute(true);

// Custom routes
$routes->post('backoffice/login', 'Backoffice::login');
$routes->get('/logout', 'Backoffice::logout');
$routes->get('/blocked', 'Backoffice::blocked');
$routes->get('/', function () {
    if (ENVIRONMENT === 'development') {
        return redirect()->to(site_url('backoffice'));
    }

    return redirect()->to('https://ieps.solar-archipelago.id');
});

$routes->group('', ['filter' => 'auth'], function ($routes) {
    $routes->get('/Dashboard', 'Home::index');
});

// Project CSMS
$routes->post('Csms/add-vendor/(:any)', 'Project\Csms::actionVendorCsms/$1');
$routes->post('Csms/edit-vendor/(:any)/(:num)', 'Project\Csms::actionVendorCsms/$1/$2');
$routes->post('Csms/add-csms', 'Project\Csms::addVendor');

// Permit
$routes->post('Permit/add-permit', 'Project\Permit::addPermit');
$routes->post('Permit/edit-permit/(:any)', 'Project\Permit::updatePermit/$1');
$routes->get('Permit/delete-permit/(:any)', 'Project\Permit::deletePermit/$1');

// Activity
$routes->post('Activity/add-Preparation', 'Project\Activity::addPreparation');
$routes->post('Activity/delete-Preparation/(:any)', 'Project\Activity::deletePreparation/$1');
$routes->post('Activity/updatePreparation', 'Project\Activity::updatePreparation');

// $routes->post('Activity/add-Observation', 'Project\Activity::addObservation');
// $routes->post('Activity/update-Observation', 'Project\Activity::updateObservation');
// $routes->get('Activity/delete-Observation/(:any)', 'Project\Activity::deleteObservation/$1');

// Activity (Observation)
$routes->post('Activity/add-Observation', 'project\Activity::addObservation');
$routes->post('Activity/update-Observation', 'project\Activity::updateObservation');
$routes->get('Activity/delete-Observation/(:any)', 'project\Activity::deleteObservation/$1');

// Project Report
$routes->post('Report/add-daily-report', 'project\Report::addDailyReport');
$routes->post('Report/add-weekly-report', 'project\Report::addWeeklyReport');
$routes->post('Report/edit-weekly-report', 'project\Report::updateWeeklyReport');


// Personnel
$routes->post('Personnel/add-personnel', 'personnel\Emergencyteam::addPersonnel');
$routes->post('Personnel/add-contact', 'personnel\Emergencyteam::addemergencycontact');
$routes->post('Personnel/edit-contact', 'personnel\Emergencyteam::updateContact');
$routes->get('Personnel/delete-contact/(:any)', 'personnel\Emergencyteam::deletecontact/$1');
$routes->post('Personnel/add-docs-evacuation', 'personnel\Emergencyteam::add_evacuation_procedure');
$routes->post('Personnel/add-competency', 'personnel\Competencymatrix::addcompetency');
$routes->get('Personnel/approve-competency/(:any)', 'personnel\Competencymatrix::approvecompetency/$1');

$routes->setAutoRoute(true);
