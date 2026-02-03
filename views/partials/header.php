<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <h1 class="logo">
                <i class="fas fa-check-circle"></i>
                <?php echo APP_NAME; ?>
            </h1>
            <div class="nav-links">
                <a href="<?php echo BASE_URL; ?>" class="btn btn-outline">
                    <i class="fas fa-list"></i> Mes tâches
                </a>
                <a href="<?php echo BASE_URL; ?>?action=create" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Nouvelle tâche
                </a>
            </div>
        </div>
    </nav>

    <main class="main-content">
        <div class="container">
