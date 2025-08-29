const express = require('express');
const router = express.Router();
const livreController = require('../controllers/livreController');
const { authenticateToken, authorizeRoles } = require('../middleware/auth');

router.post('/', authenticateToken, authorizeRoles('bibliothecaire'), livreController.createLivre);
router.get('/', authenticateToken, livreController.getAllLivres);
router.get('/:id', authenticateToken, livreController.getLivreById);
router.put('/:id', authenticateToken, authorizeRoles('bibliothecaire'), livreController.updateLivre);
router.delete('/:id', authenticateToken, authorizeRoles('bibliothecaire'), livreController.deleteLivre);

module.exports = router;