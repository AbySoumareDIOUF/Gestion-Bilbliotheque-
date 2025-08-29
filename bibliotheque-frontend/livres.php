<?php
include_once 'includes/header.php';
include_once 'includes/auth.php';

// Vérifier si l'utilisateur est connecté et est un étudiant
redirectIfNotLoggedIn();
if (!isEtudiant()) {
    header('Location: dashboard.php');
    exit();
}

$page_title = "Catalogue des Livres - Bibliothèque Universitaire";

// Debug: Vérifier le token
error_log("Token: " . $_SESSION['token']);
error_log("User ID: " . $_SESSION['user_id']);

// Récupérer les livres depuis l'API
$livres = [];
$response = callAPI('GET', API_BASE_URL . '/livres', false, $_SESSION['token']);
error_log("Livres API Response: " . print_r($response, true));

if (isset($response) && !isset($response['error'])) {
    $livres = $response;
} else {
    $error_message = $response['message'] ?? "Erreur lors du chargement des livres";
}

// Récupérer les emprunts en cours de l'étudiant
$emprunts_actifs = [];
$response = callAPI('GET', API_BASE_URL . '/emprunts/etudiant/' . $_SESSION['user_id'], false, $_SESSION['token']);
if (isset($response) && !isset($response['error'])) {
    $emprunts_actifs = array_filter($response, function($emprunt) {
        return $emprunt['statut'] === 'en cours';
    });
}

// Récupérer les réservations actives de l'étudiant
$reservations_actives = [];
$response = callAPI('GET', API_BASE_URL . '/reservations', false, $_SESSION['token']);
if (isset($response) && !isset($response['error'])) {
    $reservations_actives = array_filter($response, function($reservation) {
        return $reservation['etudiant_id'] == $_SESSION['user_id'] && $reservation['statut'] === 'active';
    });
}

// Récupérer les emprunts en cours pour connaître les dates de retour
$dates_retour = [];
$response = callAPI('GET', API_BASE_URL . '/emprunts', false, $_SESSION['token']);
if (isset($response) && !isset($response['error'])) {
    foreach ($response as $emprunt) {
        if ($emprunt['statut'] === 'en cours') {
            $dates_retour[$emprunt['livre_id']] = $emprunt['date_retour_prevue'];
        }
    }
}

// Traitement de l'emprunt d'un livre
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['emprunter_livre'])) {
    $livre_id = $_POST['livre_id'];
    
    $response = callAPI('POST', API_BASE_URL . '/emprunts/etudiant', [
        'livre_id' => $livre_id
    ], $_SESSION['token']);
    
    error_log("Emprunt API Response: " . print_r($response, true));
    
    if (isset($response['message']) && strpos($response['message'], 'succès') !== false) {
        $success_message = "Livre emprunté avec succès!";
        // Recharger la page après 2 secondes
        echo '<meta http-equiv="refresh" content="2">';
    } else {
        $error_message = $response['message'] ?? "Erreur lors de l'emprunt du livre";
        if (isset($response['error'])) {
            $error_message .= " - " . $response['error'];
        }
    }
}

// Traitement de la réservation d'un livre
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reserver_livre'])) {
    $livre_id = $_POST['livre_id'];
    
    $response = callAPI('POST', API_BASE_URL . '/reservations', [
        'livre_id' => $livre_id
    ], $_SESSION['token']);
    
    error_log("Reservation API Response: " . print_r($response, true));
    
    if (isset($response['message']) && strpos($response['message'], 'succès') !== false) {
        $success_message = "Livre réservé avec succès!";
        // Recharger la page après 2 secondes
        echo '<meta http-equiv="refresh" content="2">';
    } else {
        $error_message = $response['message'] ?? "Erreur lors de la réservation du livre";
        if (isset($response['error'])) {
            $error_message .= " - " . $response['error'];
        }
    }
}
?>

<div class="row">
    <div class="col-md-12">
        <h2>Catalogue des Livres</h2>
        
        <?php if (isset($success_message)): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>
        
        <?php if (isset($error_message)): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
        <?php endif; ?>
        
        <div class="row mb-3">
            <div class="col-md-6">
                <input type="text" id="searchInput" class="form-control" placeholder="Rechercher un livre...">
            </div>
            <div class="col-md-6">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="filterAvailable">
                    <label class="form-check-label" for="filterAvailable">
                        Afficher seulement les livres disponibles
                    </label>
                </div>
            </div>
        </div>
        
        <div class="row" id="livresContainer">
            <?php if (empty($livres)): ?>
            <div class="col-12">
                <div class="alert alert-info">Aucun livre disponible pour le moment.</div>
            </div>
            <?php else: ?>
            <?php foreach ($livres as $livre): 
                // Vérifier si le livre est déjà emprunté par l'étudiant
                $estEmprunte = false;
                foreach ($emprunts_actifs as $emprunt) {
                    if ($emprunt['livre_id'] == $livre['id']) {
                        $estEmprunte = true;
                        break;
                    }
                }
                
                // Vérifier si le livre est déjà réservé par l'étudiant
                $estReserve = false;
                foreach ($reservations_actives as $reservation) {
                    if ($reservation['livre_id'] == $livre['id']) {
                        $estReserve = true;
                        break;
                    }
                }
                
                // Vérifier la date de retour prévue si le livre est indisponible
                $date_retour_prevue = null;
                if (!$livre['disponibilite'] && isset($dates_retour[$livre['id']])) {
                    $date_retour_prevue = $dates_retour[$livre['id']];
                }
                
                // Déterminer la classe CSS en fonction de la disponibilité
                $disponibilite_class = $livre['disponibilite'] ? 'disponible' : 'indisponible';
            ?>
            <div class="col-md-4 mb-4 livre-item <?php echo $disponibilite_class; ?>">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="card-title"><?php echo htmlspecialchars($livre['titre']); ?></h5>
                    </div>
                    <div class="card-body">
                        <p class="card-text">
                            <strong>Auteur:</strong> <?php echo htmlspecialchars($livre['auteur']); ?><br>
                            <strong>Année:</strong> <?php echo htmlspecialchars($livre['annee']); ?><br>
                            <strong>ISBN:</strong> <?php echo htmlspecialchars($livre['isbn']); ?><br>
                            <strong>Disponibilité:</strong> 
                            <?php if ($livre['disponibilite']): ?>
                                <span class="badge bg-success">Disponible</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Indisponible</span>
                                <?php if ($date_retour_prevue): ?>
                                    <br><small>Retour prévu le: <?php echo date('d/m/Y', strtotime($date_retour_prevue)); ?></small>
                                <?php endif; ?>
                            <?php endif; ?>
                        </p>
                    </div>
                    <div class="card-footer">
                        <?php if ($estEmprunte): ?>
                            <button class="btn btn-success w-100" disabled>Déjà emprunté</button>
                        <?php elseif ($estReserve): ?>
                            <button class="btn btn-info w-100" disabled>Déjà réservé</button>
                        <?php elseif ($livre['disponibilite']): ?>
                            <form method="POST" action="" onsubmit="return confirm('Êtes-vous sûr de vouloir emprunter ce livre?');">
                                <input type="hidden" name="livre_id" value="<?php echo $livre['id']; ?>">
                                <button type="submit" name="emprunter_livre" class="btn btn-primary w-100">Emprunter</button>
                            </form>
                        <?php else: ?>
                            <form method="POST" action="" onsubmit="return confirm('Êtes-vous sûr de vouloir réserver ce livre?');">
                                <input type="hidden" name="livre_id" value="<?php echo $livre['id']; ?>">
                                <button type="submit" name="reserver_livre" class="btn btn-warning w-100">Réserver</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// Fonction de recherche de livres
document.getElementById('searchInput').addEventListener('keyup', function() {
    const searchText = this.value.toLowerCase();
    const livres = document.querySelectorAll('.livre-item');
    
    livres.forEach(livre => {
        const title = livre.querySelector('.card-title').textContent.toLowerCase();
        const author = livre.querySelector('.card-text').textContent.toLowerCase();
        
        if (title.includes(searchText) || author.includes(searchText)) {
            livre.style.display = 'block';
        } else {
            livre.style.display = 'none';
        }
    });
});

// Filtre de disponibilité
document.getElementById('filterAvailable').addEventListener('change', function() {
    const showOnlyAvailable = this.checked;
    const livres = document.querySelectorAll('.livre-item');
    
    livres.forEach(livre => {
        if (showOnlyAvailable) {
            if (livre.classList.contains('disponible')) {
                livre.style.display = 'block';
            } else {
                livre.style.display = 'none';
            }
        } else {
            livre.style.display = 'block';
        }
    });
});
</script>

<style>
.livre-item.indisponible {
    opacity: 0.8;
}
</style>

<?php include 'includes/footer.php'; ?>