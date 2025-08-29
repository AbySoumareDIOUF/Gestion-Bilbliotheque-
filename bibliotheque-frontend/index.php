<?php
$page_title = "Accueil - Bibliothèque Universitaire";
include 'includes/header.php';
?>

<div class="row">
    <div class="col-md-8">
        <div class="jumbotron bg-light p-5 rounded">
            <h1 class="display-4">Bienvenue à la Bibliothèque Universitaire</h1>
            <p class="lead">Gérez vos emprunts, réservations et explorez notre catalogue de livres.</p>
            <hr class="my-4">
            <p>Notre système vous permet de découvrir des milliers de livres, de gérer vos emprunts et de faire des réservations facilement.</p>
            <?php if (!isset($_SESSION['user_id'])): ?>
            <a class="btn btn-primary btn-lg" href="register.php" role="button">Créer un compte</a>
            <?php else: ?>
            <a class="btn btn-primary btn-lg" href="livres.php" role="button">Explorer le catalogue</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Accès rapide</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="livres.php" class="btn btn-outline-primary">Voir les livres</a>
                    <a href="emprunts.php" class="btn btn-outline-primary">Mes emprunts</a>
                    <a href="reservations.php" class="btn btn-outline-primary">Mes réservations</a>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'bibliothecaire'): ?>
                    <a href="etudiants.php" class="btn btn-outline-accent">Gérer les étudiants</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Horaires d'ouverture</h5>
            </div>
            <div class="card-body">
                <ul class="list-unstyled">
                    <li>Lundi-Vendredi: 8h-20h</li>
                    <li>Samedi: 9h-17h</li>
                    <li>Dimanche: Fermé</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>