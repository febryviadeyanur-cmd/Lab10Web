<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Aplikasi Modular</title>
<style>
    body { font-family: Arial, sans-serif; margin: 0; }
    header { background: #2c3e50; color: #fff; padding: 10px 20px; }
    .layout { display: flex; min-height: 70vh; }
    nav { width: 200px; background: #ecf0f1; padding: 15px; }
    nav a { display: block; margin-bottom: 8px; text-decoration: none; color: #2c3e50; }
    main { flex: 1; padding: 20px; }
    footer { background: #2c3e50; color: #fff; text-align: center; padding: 8px; }
    table { border-collapse: collapse; }
    th, td { padding: 6px 10px; }
    .flash { background: #d4edda; padding: 8px; border: 1px solid #c3e6cb; }
</style>
</head>
<body>
<header><h1>Aplikasi Modular PHP</h1></header>
<div class="layout">
<?php include __DIR__ . "/sidebar.php"; ?>
<main>
