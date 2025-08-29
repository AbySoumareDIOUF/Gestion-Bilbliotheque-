const bcrypt = require('bcryptjs');
const jwt = require('jsonwebtoken');
const Utilisateur = require('../models/utilisateur');
const Etudiant = require('../models/etudiant');
const Bibliothecaire = require('../models/bibliothecaire');

// Fonction pour générer un matricule
function generateMatricule(nom, prenom, date_naissance) {
  const nomPart = nom.substring(0, 3).toUpperCase();
  const prenomPart = prenom.substring(0, 3).toUpperCase();
  const datePart = date_naissance.replace(/-/g, '').substring(2);
  return `${nomPart}${prenomPart}${datePart}`;
}

exports.register = async (req, res) => {
  try {
    const { email, mot_de_passe, role, nom, prenom, filiere, date_naissance, lieu_naissance, adresse, numero_carte_identite, date_embauche } = req.body;
    
    if (!email || !mot_de_passe || !role) {
      return res.status(400).json({ message: 'Tous les champs sont requis' });
    }

    // Vérifier si l'utilisateur existe déjà
    const existingUsers = await Utilisateur.findByEmail(email);
    if (existingUsers.length > 0) {
      return res.status(409).json({ message: 'Utilisateur déjà existant' });
    }

    // Hasher le mot de passe
    const hash = await bcrypt.hash(mot_de_passe, 10);

    // Créer l'utilisateur
    const userResult = await Utilisateur.create({ email, mot_de_passe: hash, role });
    const userId = userResult.insertId;

    // Si c'est un étudiant
    if (role === 'etudiant') {
      if (!nom || !prenom || !filiere) {
        await Utilisateur.delete(userId);
        return res.status(400).json({ message: 'Pour les étudiants, nom, prénom et filière sont requis' });
      }
      
      await Etudiant.create({ nom, prenom, email, filiere });
      
      const token = jwt.sign(
        { userId, email, role, nom, prenom },
        process.env.JWT_SECRET,
        { expiresIn: '24h' }
      );
      
      return res.status(201).json({ message: 'Utilisateur et étudiant créés avec succès', token, nom, prenom });
    } 
    // Si c'est un bibliothécaire
    else if (role === 'bibliothecaire') {
      if (!nom || !prenom || !date_naissance || !lieu_naissance || !adresse || !numero_carte_identite || !date_embauche) {
        await Utilisateur.delete(userId);
        return res.status(400).json({ message: 'Pour les bibliothécaires, tous les champs sont requis' });
      }
      
      const matricule = generateMatricule(nom, prenom, date_naissance);
      await Bibliothecaire.create({ 
        nom, prenom, date_naissance, lieu_naissance, adresse, 
        numero_carte_identite, date_embauche, matricule, email 
      });
      
      const token = jwt.sign(
        { userId, email, role, nom, prenom },
        process.env.JWT_SECRET,
        { expiresIn: '24h' }
      );
      
      return res.status(201).json({ message: 'Utilisateur et bibliothécaire créés avec succès', token, nom, prenom });
    } else {
      const token = jwt.sign(
        { userId, email, role },
        process.env.JWT_SECRET,
        { expiresIn: '24h' }
      );
      
      return res.status(201).json({ message: 'Utilisateur créé avec succès', token });
    }
  } catch (error) {
    console.error('Erreur lors de l\'inscription:', error);
    return res.status(500).json({ message: 'Erreur serveur lors de l\'inscription', error: error.message });
  }
};

exports.login = async (req, res) => {
  try {
    const { email, mot_de_passe } = req.body;
    
    if (!email || !mot_de_passe) {
      return res.status(400).json({ message: 'Email et mot de passe sont requis' });
    }

    // Trouver l'utilisateur par email
    const users = await Utilisateur.findByEmail(email);
    if (users.length === 0) {
      return res.status(401).json({ message: 'Authentification échouée' });
    }

    const user = users[0];
    
    // Vérifier le mot de passe
    const isMatch = await bcrypt.compare(mot_de_passe, user.mot_de_passe);
    if (!isMatch) {
      return res.status(401).json({ message: 'Authentification échouée' });
    }
    
    // Récupérer les informations de profil selon le rôle
    if (user.role === 'etudiant') {
      const etudiants = await Etudiant.findByEmail(email);
      if (etudiants.length === 0) {
        return res.status(500).json({ message: 'Erreur lors de la récupération du profil étudiant' });
      }
      
      const etudiant = etudiants[0];
      const token = jwt.sign(
        { userId: user.id, email: user.email, role: user.role, nom: etudiant.nom, prenom: etudiant.prenom },
        process.env.JWT_SECRET,
        { expiresIn: '24h' }
      );
      
      return res.status(200).json({ message: 'Authentification réussie', token, nom: etudiant.nom, prenom: etudiant.prenom });
    } else if (user.role === 'bibliothecaire') {
      const bibliothecaires = await Bibliothecaire.findByEmail(email);
      if (bibliothecaires.length === 0) {
        return res.status(500).json({ message: 'Erreur lors de la récupération du profil bibliothécaire' });
      }
      
      const bibliothecaire = bibliothecaires[0];
      const token = jwt.sign(
        { userId: user.id, email: user.email, role: user.role, nom: bibliothecaire.nom, prenom: bibliothecaire.prenom },
        process.env.JWT_SECRET,
        { expiresIn: '24h' }
      );
      
      return res.status(200).json({ message: 'Authentification réussie', token, nom: bibliothecaire.nom, prenom: bibliothecaire.prenom });
    } else {
      const token = jwt.sign(
        { userId: user.id, email: user.email, role: user.role },
        process.env.JWT_SECRET,
        { expiresIn: '24h' }
      );
      
      return res.status(200).json({ message: 'Authentification réussie', token });
    }
  } catch (error) {
    console.error('Erreur lors de la connexion:', error);
    return res.status(500).json({ message: 'Erreur serveur lors de la connexion', error: error.message });
  }
};