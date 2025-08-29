const Reservation = require('../models/reservation');
const Livre = require('../models/livre');
const Emprunt = require('../models/emprunt');

exports.createReservation = async (req, res) => {
  try {
    const { livre_id } = req.body;
    const etudiant_id = req.user.userId;
    
    if (!livre_id) {
      return res.status(400).json({ message: 'Livre ID est requis' });
    }

    // Vérifier si le livre existe
    const livres = await Livre.findById(livre_id);
    if (!livres || livres.length === 0) {
      return res.status(404).json({ message: 'Livre non trouvé' });
    }

    // Vérifier si l'utilisateur a déjà une réservation active
    const reservations = await Reservation.findByLivreId(livre_id);
    const reservationExistante = reservations.find(r => 
      r.etudiant_id == etudiant_id && r.statut === 'active'
    );
    
    if (reservationExistante) {
      return res.status(400).json({ message: 'Vous avez déjà une réservation active pour ce livre' });
    }

    // Calculer la date de disponibilité
    let date_disponible = new Date();
    
    // Vérifier si le livre est actuellement emprunté
    const emprunts = await Emprunt.findByLivreId(livre_id);
    if (emprunts && emprunts.length > 0 && emprunts[0].statut === 'en cours') {
      date_disponible = new Date(emprunts[0].date_retour_prevue);
      date_disponible.setDate(date_disponible.getDate() + 1);
    }
    
    // Vérifier s'il y a déjà des réservations pour ce livre
    if (reservations.length > 0) {
      // Prendre la dernière date de disponibilité et ajouter 15 jours
      const derniereReservation = reservations[reservations.length - 1];
      date_disponible = new Date(derniereReservation.date_disponible);
      date_disponible.setDate(date_disponible.getDate() + 15);
    }
    
    // Créer la réservation
    const result = await Reservation.create({
      livre_id,
      etudiant_id,
      date_reservation: new Date(),
      date_disponible
    });
    
    res.status(201).json({ message: 'Réservation créée avec succès', id: result.insertId });
  } catch (error) {
    console.error('Erreur lors de la création de la réservation:', error);
    res.status(500).json({ message: 'Erreur serveur', error: error.message });
  }
};

exports.getAllReservations = async (req, res) => {
  try {
    const results = await Reservation.findAll();
    res.status(200).json(results);
  } catch (error) {
    res.status(500).json({ message: 'Erreur lors de la récupération des réservations', error: error.message });
  }
};

exports.getReservationsByLivreId = async (req, res) => {
  try {
    const { livre_id } = req.params;
    const results = await Reservation.findByLivreId(livre_id);
    res.status(200).json(results);
  } catch (error) {
    res.status(500).json({ message: 'Erreur lors de la récupération des réservations', error: error.message });
  }
};

exports.annulerReservation = async (req, res) => {
  try {
    const { id } = req.params;
    const result = await Reservation.updateStatut(id, 'annulée');
    
    if (result.affectedRows === 0) {
      return res.status(404).json({ message: 'Réservation non trouvée' });
    }
    
    res.status(200).json({ message: 'Réservation annulée avec succès' });
  } catch (error) {
    res.status(500).json({ message: 'Erreur lors de l\'annulation de la réservation', error: error.message });
  }
};

exports.convertirReservationEnEmprunt = async (req, res) => {
  try {
    const { id } = req.params;
    
    // Récupérer la réservation
    const reservations = await Reservation.findById(id);
    console.log('Résultat de Reservation.findById:', reservations);
    
    if (!reservations || reservations.length === 0) {
      return res.status(404).json({ message: 'Réservation non trouvée' });
    }
    
    const reservation = reservations[0];
    
    // Vérifier si le livre est disponible
    const livres = await Livre.findById(reservation.livre_id);
    console.log('Résultat de Livre.findById:', livres);
    
    if (!livres || livres.length === 0) {
      return res.status(404).json({ message: 'Livre non trouvé' });
    }
    
    if (!livres[0].disponibilite) {
      return res.status(400).json({ message: 'Livre non disponible' });
    }
    
    // Créer un nouvel emprunt
    const date_emprunt = new Date();
    const date_retour_prevue = new Date();
    date_retour_prevue.setDate(date_retour_prevue.getDate() + 15);
    
    const empruntResult = await Emprunt.create({
      livre_id: reservation.livre_id,
      etudiant_id: reservation.etudiant_id,
      date_emprunt: date_emprunt,
      date_retour_prevue: date_retour_prevue
    });
    
    console.log('Résultat de Emprunt.create:', empruntResult);
    
    // Mettre à jour le statut de la réservation
    await Reservation.updateStatut(id, 'convertie');
    
    // Mettre à jour la disponibilité du livre
    await Livre.update(reservation.livre_id, { disponibilite: false });
    
    res.status(200).json({ message: 'Réservation convertie en emprunt avec succès' });
  } catch (error) {
    console.error('Erreur lors de la conversion:', error);
    res.status(500).json({ message: 'Erreur serveur', error: error.message });
  }
};