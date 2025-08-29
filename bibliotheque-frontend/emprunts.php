<?php
// Dans livres.php, emprunts.php, reservations.php, etc.
include_once 'includes/header.php';
include_once 'includes/auth.php';

// Vérifier si l'utilisateur est connecté et est un étudiant
redirectIfNotLoggedIn();
if (!isEtudiant()) {
    header('Location: dashboard.php');
    exit();
}

$page_title = "Mes Emprunts - Bibliothèque Universitaire";

// Récupérer les emprunts de l'étudiant
$emprunts = [];
$response = callAPI('GET', API_BASE_URL . '/emprunts/etudiant/' . $_SESSION['user_id'], false, $_SESSION['token']);
if (isset($response) && !isset($response['message'])) {
    $emprunts = $response;
}

// Séparer les emprunts en cours et l'historique
$emprunts_actifs = array_filter($emprunts, function($emprunt) {
    return $emprunt['statut'] === 'en cours';
});

$historique_emprunts = array_filter($emprunts, function($emprunt) {
    return $emprunt['statut'] === 'retourné';
});
?>

<div class="row">
    <div class="col-md-12">
        <h2>Mes Emprunts</h2>
        
        <ul class="nav nav-tabs" id="empruntsTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="actifs-tab" data-bs-toggle="tab" data-bs-target="#actifs" type="button" role="tab">
                    Emprunts en cours <span class="badge bg-primary"><?php echo count($emprunts_actifs); ?></span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="historique-tab" data-bs-toggle="tab" data-bs-target="#historique" type="button" role="tab">
                    Historique <span class="badge bg-secondary"><?php echo count($historique_emprunts); ?></span>
                </button>
            </li>
        </ul>
        
        <div class="tab-content mt-3" id="empruntsTabsContent">
            <div class="tab-pane fade show active" id="actifs" role="tabpanel">
                <?php if (empty($emprunts_actifs)): ?>
                <div class="alert alert-info">Vous n'avez aucun emprunt en cours.</div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Titre du livre</th>
                                <th>Date d'emprunt</th>
                                <th>Date de retour prévue</th>
                                <th>Statut</th>
                                <th>Jours restants</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($emprunts_actifs as $emprunt): 
                                $today = new DateTime();
                                $returnDate = new DateTime($emprunt['date_retour_prevue']);
                                $daysLeft = $today->diff($returnDate)->format('%r%a');
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($emprunt['livre_titre'] ?? 'Livre inconnu'); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($emprunt['date_emprunt'])); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($emprunt['date_retour_prevue'])); ?></td>
                                <td>
                                    <?php if ($daysLeft < 0): ?>
                                    <span class="badge bg-danger">En retard</span>
                                    <?php else: ?>
                                    <span class="badge bg-success">En cours</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php 
                                    if ($daysLeft < 0) {
                                        echo "<span class='text-danger'>" . abs($daysLeft) . " jour(s) de retard</span>";
                                    } else {
                                        echo $daysLeft . " jour(s) restant(s)";
                                    }
                                    ?>
                                    </td>
                                    <td>
                                        <form method="POST" action="/api/emprunts/<?php echo $emprunt['id']; ?>/retour">
                                            <button type="submit" class="btn btn-primary">Retourner</button>
                                        </form>
                                    </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
            
            <div class="tab-pane fade" id="historique" role="tabpanel">
                <?php if (empty($historique_emprunts)): ?>
                <div class="alert alert-info">Vous n'avez aucun emprunt dans votre historique.</div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Titre du livre</th>
                                <th>Date d'emprunt</th>
                                <th>Date de retour prévue</th>
                                <th>Date de retour effective</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($historique_emprunts as $emprunt): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($emprunt['livre_titre'] ?? 'Livre inconnu'); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($emprunt['date_emprunt'])); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($emprunt['date_retour_prevue'])); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($emprunt['date_retour_effective'])); ?></td>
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