const express = require('express');
const router = express.Router();
const reservationController = require('../controllers/reservationController');
const { authenticateToken } = require('../middleware/auth');

router.post('/', authenticateToken, reservationController.createReservation);
router.get('/', authenticateToken, reservationController.getAllReservations);
router.get('/livre/:livre_id', authenticateToken, reservationController.getReservationsByLivreId);
router.put('/:id/annuler', authenticateToken, reservationController.annulerReservation);
router.post('/:id/convertir-emprunt', authenticateToken, reservationController.convertirReservationEnEmprunt);

module.exports = router;