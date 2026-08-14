<?php
$pageTitle ??= 'Student Records';
$action ??= 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <?php require __DIR__ . '/layout.php'; ?>
</head>
<body>
    <?php require __DIR__ . '/navbar.php'; ?>

    <div class="main-content">
        <?php require __DIR__ . '/topbar.php'; ?>

        <div class="container">