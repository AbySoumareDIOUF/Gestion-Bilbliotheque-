const express = require('express');
const router = express.Router();
const empruntController = require('../controllers/empruntController');
const { authenticateToken, authorizeRoles } = require('../middleware/auth');

// Route pour les bibliothécaires (existante)
router.post('/', authenticateToken, authorizeRoles('bibliothecaire'), empruntController.createEmprunt);

// Nouvelle route pour les étudiants
router.post('/etudiant', authenticateToken, empruntController.createEmpruntEtudiant);

// Routes existantes
router.get('/', authenticateToken, authorizeRoles('bibliothecaire'), empruntController.getAllEmprunts);
router.get('/etudiant/:etudiant_id', authenticateToken, empruntController.getEmpruntsByEtudiantId);
router.put('/:id/retour', authenticateToken, authorizeRoles('bibliothecaire'), empruntController.retourEmprunt);
router.get('/retard/en-cours', authenticateToken, authorizeRoles('bibliothecaire'), empruntController.getEmpruntsEnRetard);

module.exports = router;