<?php
$activeMenu = $activeMenu ?? 'dashboard';
$datasets   = $datasets ?? [];

$pageMap = [
    'dashboard'       => 'Student/Pages/dashboard',
    'profile'         => 'Student/Pages/profile',
    'enrollment'      => 'Student/Pages/enrollment',
    'grades'          => 'Student/Pages/grades',
    'attendance'      => 'Student/Pages/attendance',
    'book-reservation'=> 'Student/Pages/book_reservation',
    'announcements'   => 'Student/Pages/announcements',
    'payment-billing' => 'Student/Pages/payment_billing',
];

$pageView = $pageMap[$activeMenu] ?? $pageMap['dashboard'];
$pageData = array_merge(['datasets' => $datasets, 'activeMenu' => $activeMenu], compact('purpose', 'features', 'tables', 'summary', 'title'));
?>
<?= view('Student/Templates/header', $pageData) ?>
<?= view($pageView, $pageData) ?>
<?= view('Student/Templates/footer') ?>
