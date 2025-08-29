<?php
include 'includes/header.php';
include 'includes/auth.php';
redirectIfNotLoggedIn();

$page_title = "Tableau de bord - Bibliothèque Universitaire";

// Récupérer les données de l'utilisateur
$emprunts = [];
$reservations = [];

if (isBibliothecaire()) {
    // Récupérer tous les emprunts pour les bibliothécaires
    $response = callAPI('GET', API_BASE_URL . '/emprunts', false, $_SESSION['token']);
    if (isset($response) && !isset($response['message'])) {
        $emprunts = $response;
    }
    
    // Récupérer tous les livres
    $response = callAPI('GET', API_BASE_URL . '/livres', false, $_SESSION['token']);
    $livres = isset($response) && !isset($response['message']) ? $response : [];
    
    // Récupérer tous les étudiants
    $response = callAPI('GET', API_BASE_URL . '/etudiants', false, $_SESSION['token']);
    $etudiants = isset($response) && !isset($response['message']) ? $response : [];
} else {
    // Récupérer les emprunts de l'étudiant
    $response = callAPI('GET', API_BASE_URL . '/emprunts/etudiant/' . $_SESSION['user_id'], false, $_SESSION['token']);
    if (isset($response) && !isset($response['message'])) {
        $emprunts = $response;
    }
    
    // Récupérer les réservations de l'étudiant
    $response = callAPI('GET', API_BASE_URL . '/reservations', false, $_SESSION['token']);
    if (isset($response) && !isset($response['message'])) {
        $reservations = array_filter($response, function($reservation) {
            return $reservation['etudiant_id'] == $_SESSION['user_id'];
        });
    }
}
?>

<div class="row">
    <div class="col-md-8">
        <h2>Tableau de bord</h2>
        
        <?php if (isBibliothecaire()): ?>
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title">Livres</h5>
                        <h3 class="card-text"><?php echo count($livres); ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title">Étudiants</h5>
                        <h3 class="card-text"><?php echo count($etudiants); ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h5 class="card-title">Emprunts</h5>
                        <h3 class="card-text"><?php echo count($emprunts); ?></h3>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Tous les emprunts en cours</h5>
            </div>
            <div class="card-body">
                <?php if (empty($emprunts)): ?>
                <p class="text-muted">Aucun emprunt en cours.</p>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Livre</th>
                                <th>Date d'emprunt</th>
                                <th>Date de retour prévue</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($emprunts as $emprunt): 
                                if ($emprunt['statut'] === 'en cours'): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($emprunt['livre_titre'] ?? 'Livre inconnu'); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($emprunt['date_emprunt'])); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($emprunt['date_retour_prevue'])); ?></td>
                                <td>
                                    <?php 
                                    $today = new DateTime();
                                    $returnDate = new DateTime($emprunt['date_retour_prevue']);
                                    if ($returnDate < $today) {
                                        echo '<span class="badge bg-danger">En retard</span>';
                                    } else {
                                        echo '<span class="badge bg-success">En cours</span>';
                                    }
                                    ?>
                                </td>
                            </tr>
                            <?php endif; endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Toutes Les réservations</h5>
            </div>
            <div class="card-body">
                <?php if (empty($reservations)): ?>
                <p class="text-muted">Aucune réservation active.</p>
                <?php else: ?>
                <ul class="list-group">
                    <?php foreach ($reservations as $reservation): 
                        if ($reservation['statut'] === 'active'): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <?php echo htmlspecialchars($reservation['livre_titre'] ?? 'Livre inconnu'); ?>
                        <span class="badge bg-primary rounded-pill"><?php echo date('d/m/Y', strtotime($reservation['date_reservation'])); ?></span>
                    </li>
                    <?php endif; endforeach; ?>
                </ul>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Actions rapides</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="livres.php" class="btn btn-outline-primary">Rechercher un livre</a>
                    <a href="emprunts.php" class="btn btn-outline-primary">Voir tous les emprunts</a>
                    <a href="reservations.php" class="btn btn-outline-primary">Gérer les réservations</a>
                    <?php if (isBibliothecaire()): ?>
                    <a href="etudiants.php" class="btn btn-outline-primary">Gérer les étudiants</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>