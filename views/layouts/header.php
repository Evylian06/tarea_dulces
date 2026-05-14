<?php require_once __DIR__ . '/../../config/paths.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, shrink-to-fit=no">
    <title><?php echo isset($page_title) ? $page_title : 'EVYAN Fitness'; ?></title>
    
    <!-- Google Icons (Material Icons) -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo asset_url('css/style.css'); ?>">
    <?php
    if (isset($page_css)) {
        $stylesheets = is_array($page_css) ? $page_css : [$page_css];
        foreach ($stylesheets as $stylesheet) {
            echo '<link rel="stylesheet" href="' . asset_url('css/' . $stylesheet) . '">' . PHP_EOL;
        }
    }
    ?>
</head>
<body>
