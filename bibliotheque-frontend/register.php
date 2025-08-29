<?php
include 'includes/config.php';
include 'includes/auth.php';

// Rediriger si déjà connecté
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

$error = '';
$success = '';
$email = '';
$nom = '';
$prenom = '';
$filiere = '';
$date_naissance = '';
$lieu_naissance = '';
$adresse = '';
$numero_carte_identite = '';
$date_embauche = '';
$role = 'etudiant';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $role = $_POST['role'] ?? 'etudiant';
    $nom = $_POST['nom'] ?? '';
    $prenom = $_POST['prenom'] ?? '';
    $filiere = $_POST['filiere'] ?? '';
    $date_naissance = $_POST['date_naissance'] ?? '';
    $lieu_naissance = $_POST['lieu_naissance'] ?? '';
    $adresse = $_POST['adresse'] ?? '';
    $numero_carte_identite = $_POST['numero_carte_identite'] ?? '';
    $date_embauche = $_POST['date_embauche'] ?? '';
    
    // Validation des champs communs
    if (!empty($email) && !empty($password) && !empty($confirm_password)) {
        if ($password !== $confirm_password) {
            $error = 'Les mots de passe ne correspondent pas';
        } else {
            // Validation des champs spécifiques au rôle
            if ($role === 'etudiant' && (empty($nom) || empty($prenom) || empty($filiere))) {
                $error = 'Pour les étudiants, tous les champs (nom, prénom, filière) sont requis';
            } else if ($role === 'bibliothecaire' && (empty($nom) || empty($prenom) || empty($date_naissance) || empty($lieu_naissance) || empty($adresse) || empty($numero_carte_identite) || empty($date_embauche))) {
                $error = 'Pour les bibliothécaires, tous les champs sont requis';
            } else {
                // Préparer les données pour l'API
                $data = [
                    'email' => $email,
                    'mot_de_passe' => $password,
                    'role' => $role
                ];
                
                // Ajouter les données selon le rôle
                if ($role === 'etudiant') {
                    $data['nom'] = $nom;
                    $data['prenom'] = $prenom;
                    $data['filiere'] = $filiere;
                } else if ($role === 'bibliothecaire') {
                    $data['nom'] = $nom;
                    $data['prenom'] = $prenom;
                    $data['date_naissance'] = $date_naissance;
                    $data['lieu_naissance'] = $lieu_naissance;
                    $data['adresse'] = $adresse;
                    $data['numero_carte_identite'] = $numero_carte_identite;
                    $data['date_embauche'] = $date_embauche;
                }
                
                $response = callAPI('POST', API_BASE_URL . '/auth/register', $data);
                
                if (isset($response['token'])) {
                    // Connecter automatiquement l'utilisateur après l'inscription
                    $tokenParts = explode('.', $response['token']);
                    $payload = base64_decode($tokenParts[1]);
                    $userData = json_decode($payload, true);
                    
                    // Stocker les informations en session
                    $_SESSION['user_id'] = $userData['userId'];
                    $_SESSION['email'] = $userData['email'];
                    $_SESSION['role'] = $userData['role'];
                    $_SESSION['token'] = $response['token'];
                    
                    // Stocker le nom et prénom
                    if (isset($response['nom'])) {
                        $_SESSION['nom'] = $response['nom'];
                    }
                    if (isset($response['prenom'])) {
                        $_SESSION['prenom'] = $response['prenom'];
                    }
                    
                    header('Location: dashboard.php');
                    exit();
                } else {
                    $error = $response['message'] ?? 'Erreur lors de la création du compte';
                }
            }
        }
    } else {
        $error = 'Veuillez remplir tous les champs obligatoires';
    }
}

$page_title = "Inscription - Bibliothèque Universitaire";
include 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Inscription</h3>
            </div>
            <div class="card-body">
                <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="" id="registerForm">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="role" class="form-label">Rôle *</label>
                                <select class="form-control" id="role" name="role" required>
                                    <option value="etudiant" <?php echo $role === 'etudiant' ? 'selected' : ''; ?>>Étudiant</option>
                                    <option value="bibliothecaire" <?php echo $role === 'bibliothecaire' ? 'selected' : ''; ?>>Bibliothécaire</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="password" class="form-label">Mot de passe *</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Confirmer le mot de passe *</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nom" class="form-label">Nom *</label>
                                <input type="text" class="form-control" id="nom" name="nom" value="<?php echo htmlspecialchars($nom); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="prenom" class="form-label">Prénom *</label>
                                <input type="text" class="form-control" id="prenom" name="prenom" value="<?php echo htmlspecialchars($prenom); ?>" required>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Champs spécifiques aux étudiants -->
                    <div id="studentFields" style="<?php echo $role === 'etudiant' ? '' : 'display: none;'; ?>">
                        <div class="mb-3">
                            <label for="filiere" class="form-label">Filière *</label>
                            <select class="form-control" id="filiere" name="filiere" <?php echo $role === 'etudiant' ? 'required' : ''; ?>>
                                <option value="">Sélectionnez une filière</option>
                                <option value="Informatique" <?php echo $filiere === 'Informatique' ? 'selected' : ''; ?>>Informatique</option>
                                <option value="Mathématiques" <?php echo $filiere === 'Mathématiques' ? 'selected' : ''; ?>>Mathématiques</option>
                                <option value="Physique" <?php echo $filiere === 'Physique' ? 'selected' : ''; ?>>Physique</option>
                                <option value="Chimie" <?php echo $filiere === 'Chimie' ? 'selected' : ''; ?>>Chimie</option>
                                <option value="Biologie" <?php echo $filiere === 'Biologie' ? 'selected' : ''; ?>>Biologie</option>
                                <option value="Droit" <?php echo $filiere === 'Droit' ? 'selected' : ''; ?>>Droit</option>
                                <option value="Économie" <?php echo $filiere === 'Économie' ? 'selected' : ''; ?>>Économie</option>
                                <option value="Lettres" <?php echo $filiere === 'Lettres' ? 'selected' : ''; ?>>Lettres</option>
                                <option value="Histoire" <?php echo $filiere === 'Histoire' ? 'selected' : ''; ?>>Histoire</option>
                                <option value="Philosophie" <?php echo $filiere === 'Philosophie' ? 'selected' : ''; ?>>Philosophie</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Champs spécifiques aux bibliothécaires -->
                    <div id="librarianFields" style="<?php echo $role === 'bibliothecaire' ? '' : 'display: none;'; ?>">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="date_naissance" class="form-label">Date de naissance *</label>
                                    <input type="date" class="form-control" id="date_naissance" name="date_naissance" value="<?php echo htmlspecialchars($date_naissance); ?>" <?php echo $role === 'bibliothecaire' ? 'required' : ''; ?>>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="lieu_naissance" class="form-label">Lieu de naissance *</label>
                                    <input type="text" class="form-control" id="lieu_naissance" name="lieu_naissance" value="<?php echo htmlspecialchars($lieu_naissance); ?>" <?php echo $role === 'bibliothecaire' ? 'required' : ''; ?>>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="adresse" class="form-label">Adresse *</label>
                            <textarea class="form-control" id="adresse" name="adresse" rows="3" <?php echo $role === 'bibliothecaire' ? 'required' : ''; ?>><?php echo htmlspecialchars($adresse); ?></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="numero_carte_identite" class="form-label">Numéro de carte d'identité *</label>
                                    <input type="text" class="form-control" id="numero_carte_identite" name="numero_carte_identite" value="<?php echo htmlspecialchars($numero_carte_identite); ?>" <?php echo $role === 'bibliothecaire' ? 'required' : ''; ?>>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="date_embauche" class="form-label">Date d'embauche *</label>
                                    <input type="date" class="form-control" id="date_embauche" name="date_embauche" value="<?php echo htmlspecialchars($date_embauche); ?>" <?php echo $role === 'bibliothecaire' ? 'required' : ''; ?>>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">S'inscrire</button>
                </form>
                
                <div class="mt-3">
                    <p>Déjà un compte ? <a href="login.php">Se connecter</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Afficher/masquer les champs en fonction du rôle
document.getElementById('role').addEventListener('change', function() {
    const studentFields = document.getElementById('studentFields');
    const librarianFields = document.getElementById('librarianFields');
    const isStudent = this.value === 'etudiant';
    const isLibrarian = this.value === 'bibliothecaire';
    
    studentFields.style.display = isStudent ? 'block' : 'none';
    librarianFields.style.display = isLibrarian ? 'block' : 'none';
    
    // Mettre à jour les attributs required
    document.getElementById('filiere').required = isStudent;
    document.getElementById('date_naissance').required = isLibrarian;
    document.getElementById('lieu_naissance').required = isLibrarian;
    document.getElementById('adresse').required = isLibrarian;
    document.getElementById('numero_carte_identite').required = isLibrarian;
    document.getElementById('date_embauche').required = isLibrarian;
});
</script>

<?php include 'includes/footer.php'; ?>