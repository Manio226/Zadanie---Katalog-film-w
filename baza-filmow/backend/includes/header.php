<?php
declare(strict_types=1);
$pageTitle = $pageTitle ?? 'Baza filmów';
$current = basename($_SERVER['SCRIPT_NAME'] ?? '');
$inAdmin = str_contains(str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? ''), '/admin/');
$base = $inAdmin ? '../' : '';
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> — Baza filmów</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,700&family=Source+Sans+3:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e($base) ?>frontend/css/style.css">
</head>
<body>
<header class="site-header">
    <a class="logo" href="<?= e($base) ?>index.php">Baza filmów</a>
    <nav>
        <a href="<?= e($base) ?>index.php" class="<?= $current === 'index.php' && !$inAdmin ? 'active' : '' ?>">Filmy</a>
        <a href="<?= e($base) ?>aktorzy.php" class="<?= $current === 'aktorzy.php' ? 'active' : '' ?>">Aktorzy</a>
        <a href="<?= e($base) ?>admin/index.php" class="<?= $inAdmin ? 'active' : '' ?>">Panel</a>
    </nav>
</header>
<main class="container">
