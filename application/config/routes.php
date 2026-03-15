<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes with
| underscores in the controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'auth';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Auth routes
$route['login'] = 'auth/login';
$route['logout'] = 'auth/logout';
$route['setup-db'] = 'auth/setup_db';

// Dashboard
$route['dashboard'] = 'dashboard';

// Leads
$route['leads'] = 'leads';
$route['leads/pipeline'] = 'leads/pipeline';
$route['leads/create'] = 'leads/create';
$route['leads/edit/(:num)'] = 'leads/edit/$1';
$route['leads/view/(:num)'] = 'leads/view/$1';
$route['leads/delete/(:num)'] = 'leads/delete/$1';
$route['leads/convert/(:num)'] = 'leads/convert/$1';
$route['leads/update_status'] = 'leads/update_status';

// Clients
$route['clients'] = 'clients';
$route['clients/create'] = 'clients/create';
$route['clients/edit/(:num)'] = 'clients/edit/$1';
$route['clients/view/(:num)'] = 'clients/view/$1';
$route['clients/delete/(:num)'] = 'clients/delete/$1';

// Deals
$route['deals'] = 'deals';
$route['deals/create'] = 'deals/create';
$route['deals/edit/(:num)'] = 'deals/edit/$1';
$route['deals/delete/(:num)'] = 'deals/delete/$1';
$route['deals/update_stage'] = 'deals/update_stage';

// Projects
$route['projects'] = 'projects';
$route['projects/create'] = 'projects/create';
$route['projects/edit/(:num)'] = 'projects/edit/$1';
$route['projects/view/(:num)'] = 'projects/view/$1';
$route['projects/delete/(:num)'] = 'projects/delete/$1';

// Tasks
$route['tasks'] = 'tasks';
$route['tasks/board'] = 'tasks/board';
$route['tasks/create'] = 'tasks/create';
$route['tasks/edit/(:num)'] = 'tasks/edit/$1';
$route['tasks/delete/(:num)'] = 'tasks/delete/$1';
$route['tasks/update_status'] = 'tasks/update_status';

// Invoices
$route['invoices'] = 'invoices';
$route['invoices/create'] = 'invoices/create';
$route['invoices/edit/(:num)'] = 'invoices/edit/$1';
$route['invoices/view/(:num)'] = 'invoices/view/$1';
$route['invoices/delete/(:num)'] = 'invoices/delete/$1';
$route['invoices/add_payment/(:num)'] = 'invoices/add_payment/$1';
$route['invoices/print_invoice/(:num)'] = 'invoices/print_invoice/$1';

// Passwords
$route['passwords'] = 'passwords';
$route['passwords/create'] = 'passwords/create';
$route['passwords/edit/(:num)'] = 'passwords/edit/$1';
$route['passwords/delete/(:num)'] = 'passwords/delete/$1';
$route['passwords/decrypt/(:num)'] = 'passwords/decrypt/$1';

// Reports
$route['reports'] = 'reports';

// Users
$route['users'] = 'users';
$route['users/create'] = 'users/create';
$route['users/edit/(:num)'] = 'users/edit/$1';
$route['users/delete/(:num)'] = 'users/delete/$1';

// API routes for AJAX
$route['api/leads/(:any)'] = 'api/leads/$1';
$route['api/deals/(:any)'] = 'api/deals/$1';
$route['api/search'] = 'api/search';
$route['api/notifications'] = 'api/notifications';
$route['api/dashboard_stats'] = 'api/dashboard_stats';
