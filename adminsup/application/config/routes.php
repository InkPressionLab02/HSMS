<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Akses root http://localhost/hsms/adminsupup/ langsung ke landing
$route['default_controller'] = 'Landing';

// 1. Landing Page -> http://localhost/hsms/adminsup/landing
$route['landing'] = 'Landing';

// 2. Login -> http://localhost/hsms/adminsup/login
$route['login'] = 'Auth/login';

// 3. Registrasi -> http://localhost/hsms/adminsup/registrasi
$route['registrasi'] = 'Auth/registrasi';

// 4. Dashboard -> http://localhost/hsms/adminsup/dashboard
$route['dashboard'] = 'Dashboard';

// Logout
$route['logout'] = 'Auth/logout';

$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;