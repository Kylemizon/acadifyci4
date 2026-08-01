<?php
$activeMenu = $activeMenu ?? 'dashboard';
$datasets   = $datasets ?? [];

$pageMap = [
    'dashboard'        => 'Parent/Pages/dashboard',
    'child-information'=> 'Parent/Pages/child_information',
    'enrollment'       => 'Parent/Pages/enrollment',
    'attendance'       => 'Parent/Pages/attendance',
    'grades'           => 'Parent/Pages/grades',
    'book-reservation' => 'Parent/Pages/book_reservation',
    'announcements'    => 'Parent/Pages/announcements',
    'payment-billing'  => 'Parent/Pages/payment_billing',
];

$pageView = $pageMap[$activeMenu] ?? $pageMap['dashboard'];
$pageData = array_merge(['datasets' => $datasets, 'activeMenu' => $activeMenu], compact('purpose', 'features', 'tables', 'summary', 'title'));
?>
<?= view('Parent/Templates/header', $pageData) ?>
<?= view($pageView, $pageData) ?>
<?= view('Parent/Templates/footer') ?>
