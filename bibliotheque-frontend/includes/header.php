<?php
// Inclure le fichier d'authentification une seule fois
include_once 'auth.php';

$page_title = isset($page_title) ? $page_title : 'Bibliothèque Universitaire';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">Bibliothèque Universitaire</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Accueil</a>
                    </li>
                    <?php if (isLoggedIn()): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="livres.php">Livres</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="emprunts.php">Emprunts</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="reservations.php">Réservations</a>
                    </li>
                    <?php if (isBibliothecaire()): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="etudiants.php">Étudiants</a>
                    </li>
                    <?php endif; ?>
                    <?php endif; ?>
                </ul>
                <ul class="navbar-nav">
                    <?php if (isLoggedIn()): ?>
                    <li class="nav-item">
                        <span class="nav-link">Bonjour, 
                        <?php 
                        if (isset($_SESSION['prenom']) && isset($_SESSION['nom'])) {
                            echo $_SESSION['prenom'] . ' ' . $_SESSION['nom'];
                        } else {
                            echo $_SESSION['email'];
                        }
                        ?> 
                        (<?php echo $_SESSION['role']; ?>)
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Déconnexion</a>
                    </li>
                    <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Connexion</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="register.php">Inscription</a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <main class="container mt-4">