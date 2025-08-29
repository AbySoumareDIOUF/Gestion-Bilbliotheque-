const express = require('express');
const router = express.Router();
const etudiantController = require('../controllers/etudiantController');
const { authenticateToken, authorizeRoles } = require('../middleware/auth');

router.post('/', authenticateToken, authorizeRoles('bibliothecaire'), etudiantController.createEtudiant);
router.get('/', authenticateToken, authorizeRoles('bibliothecaire'), etudiantController.getAllEtudiants);
router.get('/:id', authenticateToken, authorizeRoles('bibliothecaire'), etudiantController.getEtudiantById);
router.put('/:id', authenticateToken, authorizeRoles('bibliothecaire'), etudiantController.updateEtudiant);
router.delete('/:id', authenticateToken, authorizeRoles('bibliothecaire'), etudiantController.deleteEtudiant);

module.exports = router;