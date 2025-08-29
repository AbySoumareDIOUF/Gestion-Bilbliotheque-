<?php
include 'includes/config.php';
include 'includes/auth.php';

// Rediriger si déjà connecté
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (!empty($email) && !empty($password)) {
        $response = callAPI('POST', API_BASE_URL . '/auth/login', [
            'email' => $email,
            'mot_de_passe' => $password
        ]);
        
        // Debug: afficher la réponse de l'API
        // echo '<pre>'; print_r($response); echo '</pre>'; exit();
        
        if (isset($response['token'])) {
            // Décoder le token JWT pour obtenir les informations utilisateur
            $tokenParts = explode('.', $response['token']);
            if (count($tokenParts) === 3) {
                $payload = base64_decode($tokenParts[1]);
                $userData = json_decode($payload, true);
                
                // Stocker les informations en session
                $_SESSION['user_id'] = $userData['userId'];
                $_SESSION['email'] = $userData['email'];
                $_SESSION['role'] = $userData['role'];
                $_SESSION['token'] = $response['token'];
                
                // Stocker le nom et prénom si disponibles dans la réponse
                if (isset($response['nom'])) {
                    $_SESSION['nom'] = $response['nom'];
                }
                if (isset($response['prenom'])) {
                    $_SESSION['prenom'] = $response['prenom'];
                }
                
                header('Location: dashboard.php');
                exit();
            } else {
                $error = 'Token JWT invalide';
            }
        } else {
            $error = $response['message'] ?? 'Erreur de connexion à l\'API';
            if (isset($response['http_code']) && $response['http_code'] >= 500) {
                $error .= ' (Erreur serveur)';
            }
        }
    } else {
        $error = 'Veuillez remplir tous les champs';
    }
}

$page_title = "Connexion - Bibliothèque Universitaire";
include 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Connexion</h3>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                <div class="alert alert-danger">
                    <strong>Erreur:</strong> <?php echo $error; ?>
                    <div class="mt-2 small">
                        Vérifiez que le serveur backend est démarré sur le port 3000.
                    </div>
                </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Mot de passe</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Se connecter</button>
                </form>
                
                <div class="mt-3 text-center">
                    <p>Pas encore de compte ? <a href="register.php">S'inscrire</a></p>
                </div>
            
            </div>
        </div>
    </div>
</div>

<script>
// Vérifier si l'API est accessible
fetch('<?php echo API_BASE_URL; ?>/health')
    .then(response => response.json())
    .then(data => {
        document.getElementById('apiStatus').textContent = 'Connecté';
        document.getElementById('apiStatus').className = 'text-success';
    })
    .catch(error => {
        document.getElementById('apiStatus').textContent = 'Non connecté - ' + error;
        document.getElementById('apiStatus').className = 'text-danger';
    });
</script>

<?php include 'includes/footer.php'; ?>