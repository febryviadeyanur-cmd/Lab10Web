<?php
$routeKey = $routeKey ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aplikasi Modular PHP</title>
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body>
<header class="site-header">
    <h1>Aplikasi Modular PHP</h1>
</header>

<div class="layout">
    <?php include __DIR__ . '/sidebar.php'; ?>
    <main class="content">