<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garments GMS - Admin Dashboard</title>
    <?php
    // Calculate relative path to assets from current page location
    $scriptPath = $_SERVER['SCRIPT_NAME'];
    $dirPath = dirname($scriptPath);
    // Count directory depth (number of / separators, excluding leading /)
    $depth = $dirPath === '/' || $dirPath === '\\' ? 0 : substr_count(trim($dirPath, '/'), '/') + 1;
    $cssPath = ($depth > 0 ? str_repeat('../', $depth) : '') . 'assets/css/style.css';
    ?>
    <link rel="stylesheet" href="<?= $cssPath ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<div class="container">
