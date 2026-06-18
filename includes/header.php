<?php
$currentPage = $_GET['page'] ?? 'dashboard';
$pageTitles  = [
  'dashboard'   => 'Dashboard',
  'today'       => "Today's Schedule",
  'doctors'     => 'Doctors',
  'specialties' => 'Specialties',
  'users'       => 'User Accounts',
  'logs'        => 'Activity Log',
  'rooms'       => 'Rooms',
  'today'       => "Today's Clinic",
];
$pageTitle = $pageTitles[$currentPage] ?? ucfirst($currentPage);
?><!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BMCIS &mdash; <?= e($pageTitle) ?></title>
  <link rel="icon" type="image/jpeg" href="<?= BASE_URL ?>/assets/images/bmc.jpeg">
  <link rel="shortcut icon" type="image/jpeg" href="<?= BASE_URL ?>/assets/images/bmc.jpeg">
  <link rel="apple-touch-icon" href="<?= BASE_URL ?>/assets/images/bmc.jpeg">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
  <script>
    (function() {
      var t = localStorage.getItem('bmcis_theme') || 'light';
      document.documentElement.setAttribute('data-theme', t);
    })();
  </script>
</head>
<body>
<div class="wrapper d-flex">