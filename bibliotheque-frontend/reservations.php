<?php
include_once 'includes/header.php';
include_once 'includes/auth.php';

// Vérifier si l'utilisateur est connecté et est un étudiant
redirectIfNotLoggedIn();
if (!isEtudiant()) {
    header('Location: dashboard.php');
    exit();
}
$page_title = "Mes Réservations - Bibliothèque Universitaire";

// Récupérer les réservations de l'étudiant
$reservations = [];
$response = callAPI('GET', API_BASE_URL . '/reservations', false, $_SESSION['token']);
if (isset($response) && !isset($response['error'])) {
    $reservations = array_filter($response, function($reservation) {
        return $reservation['etudiant_id'] == $_SESSION['user_id'];
    });
}

// Séparer les réservations actives et l'historique
$reservations_actives = array_filter($reservations, function($reservation) {
    return $reservation['statut'] === 'active';
});

$reservations_terminees = array_filter($reservations, function($reservation) {
    return $reservation['statut'] !== 'active';
});

// Traitement de l'annulation d'une réservation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['annuler_reservation'])) {
    $reservation_id = $_POST['reservation_id'];
    
    $response = callAPI('PUT', API_BASE_URL . '/reservations/' . $reservation_id . '/annuler', [], $_SESSION['token']);
    
    if (isset($response['message']) && strpos($response['message'], 'succès') !== false) {
        $success_message = "Réservation annulée avec succès!";
        header("Refresh:2");
    } else {
        $error_message = $response['message'] ?? "Erreur lors de l'annulation de la réservation";
    }
}

// Traitement de la conversion d'une réservation en emprunt
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['convertir_emprunt'])) {
    $reservation_id = $_POST['reservation_id'];
    
    $response = callAPI('POST', API_BASE_URL . '/reservations/' . $reservation_id . '/convertir-emprunt', [], $_SESSION['token']);
    
    if (isset($response['message']) && strpos($response['message'], 'succès') !== false) {
        $success_message = "Réservation convertie en emprunt avec succès!";
        header("Refresh:2");
    } else {
        $error_message = $response['message'] ?? "Erreur lors de la conversion";
    }
}
?>

<div class="row">
    <div class="col-md-12">
        <h2>Mes Réservations</h2>
        
        <?php if (isset($success_message)): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>
        
        <?php if (isset($error_message)): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
        <?php endif; ?>
        
        <ul class="nav nav-tabs" id="reservationsTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="actives-tab" data-bs-toggle="tab" data-bs-target="#actives" type="button" role="tab">
                    Réservations actives <span class="badge bg-primary"><?php echo count($reservations_actives); ?></span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="terminees-tab" data-bs-toggle="tab" data-bs-target="#terminees" type="button" role="tab">
                    Réservations terminées <span class="badge bg-secondary"><?php echo count($reservations_terminees); ?></span>
                </button>
            </li>
        </ul>
        
        <div class="tab-content mt-3" id="reservationsTabsContent">
            <div class="tab-pane fade show active" id="actives" role="tabpanel">
                <?php if (empty($reservations_actives)): ?>
                <div class="alert alert-info">Vous n'avez aucune réservation active.</div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Titre du livre</th>
                                <th>Date de réservation</th>
                                <th>Date de disponibilité</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reservations_actives as $reservation): 
                                $aujourdhui = new DateTime();
                                $date_disponible = new DateTime($reservation['date_disponible']);
                                $est_disponible = $aujourdhui >= $date_disponible;
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($reservation['livre_titre'] ?? 'Livre inconnu'); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($reservation['date_reservation'])); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($reservation['date_disponible'])); ?></td>
                                <td>
                                    <?php if ($est_disponible): ?>
                                        <span class="badge bg-success">Disponible</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning">En attente</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($est_disponible): ?>
                                        <form method="POST" action="">
                                            <input type="hidden" name="reservation_id" value="<?php echo $reservation['id']; ?>">
                                            <button type="submit" name="convertir_emprunt" class="btn btn-success btn-sm">Récupérer</button>
                                        </form>
                                    <?php endif; ?>
                                    <form method="POST" action="" onsubmit="return confirm('Êtes-vous sûr de vouloir annuler cette réservation?');" style="display:inline;">
                                        <input type="hidden" name="reservation_id" value="<?php echo $reservation['id']; ?>">
                                        <button type="submit" name="annuler_reservation" class="btn btn-danger btn-sm">Annuler</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
            
            <div class="tab-pane fade" id="terminees" role="tabpanel">
                <?php if (empty($reservations_terminees)): ?>
                <div class="alert alert-info">Vous n'avez aucune réservation terminée.</div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Titre du livre</th>
                                <th>Date de réservation</th>
                                <th>Date de disponibilité</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reservations_terminees as $reservation): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($reservation['livre_titre'] ?? 'Livre inconnu'); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($reservation['date_reservation'])); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($reservation['date_disponible'])); ?></td>
                                <td>
                                    <span class="badge bg-secondary"><?php echo ucfirst($reservation['statut']); ?></span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>