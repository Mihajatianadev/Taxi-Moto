<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Taxi Moto - Gestion des courses</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php
    // Détection automatique du base href (portable sur n'importe quel PC)
    $isBuiltInServer = php_sapi_name() === 'cli-server';
    if ($isBuiltInServer) {
        // Serveur PHP intégré
        $baseHref = '/';
    } else {
        // Apache/XAMPP : détection automatique du chemin
        $scriptName = isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '';
        $baseHref = str_replace('index.php', '', $scriptName);
        if (empty($baseHref)) {
            $baseHref = '/';
        }
    }
    ?>
    <base href="<?php echo $baseHref; ?>">
    <!-- chemins relatifs depuis /public -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="neu-wrapper">
    <nav class="navbar navbar-expand-lg neu-navbar px-3 px-lg-4">
        <a class="navbar-brand d-flex align-items-center gap-2" href="./">
            <span class="d-inline-flex align-items-center justify-content-center rounded-circle"
                  style="width:34px;height:34px;border:2px solid #ffd700;">
                <span style="font-size:0.9rem;font-weight:700;color:#ffd700;">TM</span>
            </span>
            <span class="d-none d-sm-inline">Taxi Moto</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Accueil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php/course/ajouter-conducteur">Ajouter Conducteur</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php/course/ajouter-moto">Ajouter Moto</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php/course/validation">Validation</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php/course/bilan">Bilan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php/course/bilan-conducteur">Bilan Conducteur</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php/course/parametres">Paramètres</a>
                </li>
            </ul>
        </div>
    </nav>
    <main class="flex-fill">


