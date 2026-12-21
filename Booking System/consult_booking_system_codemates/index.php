<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';

$a = $_GET['action'] ?? 'dashboard';
if ($a === 'logout') { $_SESSION = []; session_destroy(); go('index.php'); }

require __DIR__ . '/auth/process.php';

if (!me() && !in_array($a, ['register', 'login'], true)) $a = 'login';
if (me()) login_required();
if (me()) reminders($pdo);

if ($a === 'login' || $a === 'register') {
    require __DIR__ . '/auth/form.php';
    exit;
}

$uid = (int) me()['id'];
$role = me()['role'];

$routes = [
    'dashboard' => __DIR__ . '/pages/dashboard.php',
    'slots' => __DIR__ . '/pages/student/slots.php',
    'book' => __DIR__ . '/pages/student/book.php',
    'bookings' => __DIR__ . '/pages/student/bookings.php',
    'calendar' => __DIR__ . '/pages/student/calendar.php',
    'slots_manage' => __DIR__ . '/pages/lecturer/slots_manage.php',
    'requests' => __DIR__ . '/pages/lecturer/requests.php',
    'upcoming' => __DIR__ . '/pages/lecturer/upcoming.php',
    'notifications' => __DIR__ . '/pages/notifications.php',
];

$studentRoutes = ['slots', 'book', 'bookings', 'calendar'];
$lecturerRoutes = ['slots_manage', 'requests', 'upcoming'];
if (in_array($a, $studentRoutes, true) && $role !== 'Student') { http_response_code(403); exit('Access denied'); }
if (in_array($a, $lecturerRoutes, true) && $role !== 'Lecturer') { http_response_code(403); exit('Access denied'); }
if (!isset($routes[$a])) { http_response_code(404); exit('Page not found'); }
require $routes[$a];
