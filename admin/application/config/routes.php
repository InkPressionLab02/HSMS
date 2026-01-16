<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Akses root http://localhost/hsms/admin/ langsung ke landing
$route['default_controller'] = 'Landing';

// 1. Landing Page -> http://localhost/hsms/admin/landing
$route['landing'] = 'Landing';

// 2. Login -> http://localhost/hsms/admin/login
$route['login'] = 'Auth/login';

// 3. Registrasi -> http://localhost/hsms/admin/registrasi
$route['registrasi'] = 'Auth/registrasi';

// 4. Dashboard -> http://localhost/hsms/admin/dashboard
$route['dashboard'] = 'Dashboard';

// 5. Blog Page -> http://localhost/hsms/admin/blog
$route['admin/blog'] = 'landing/blog';

// Logout
$route['logout'] = 'Auth/logout';

$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;