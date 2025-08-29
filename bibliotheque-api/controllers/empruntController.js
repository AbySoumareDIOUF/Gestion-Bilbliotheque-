const Emprunt = require('../models/emprunt');
const Livre = require('../models/livre');
const Reservation = require('../models/reservation');

// Fonction pour les bibliothécaires (DOIT ÊTRE DÉFINIE)
exports.createEmprunt = async (req, res) => {
  try {
    const { livre_id, etudiant_id } = req.body;
    const date_emprunt = new Date();
    const date_retour_prevue = new Date();
    date_retour_prevue.setDate(date_retour_prevue.getDate() + 15);
    
    if (!livre_id || !etudiant_id) {
      return res.status(400).json({ message: 'Livre ID et étudiant ID sont requis' });
    }

    // Vérifier si le livre est disponible
    const livres = await Livre.findById(livre_id);
    if (!livres || livres.length === 0) {
      return res.status(404).json({ message: 'Livre non trouvé' });
    }
    if (!livres[0].disponibilite) {
      return res.status(400).json({ message: 'Livre non disponible' });
    }

    // Créer l'emprunt
    const result = await Emprunt.create({ livre_id, etudiant_id, date_emprunt, date_retour_prevue });
    
    // Mettre à jour la disponibilité du livre
    await Livre.update(livre_id, { disponibilite: false });
    
    res.status(201).json({ message: 'Emprunt créé avec succès', id: result.insertId });
  } catch (error) {
    console.error('Erreur lors de la création de l\'emprunt:', error);
    res.status(500).json({ message: 'Erreur serveur', error: error.message });
  }
};

// Fonction pour les étudiants
exports.createEmpruntEtudiant = async (req, res) => {
  try {
    // L'étudiant ne peut emprunter que pour lui-même
    const etudiant_id = req.user.userId;
    const { livre_id } = req.body;
    
    const date_emprunt = new Date();
    const date_retour_prevue = new Date();
    date_retour_prevue.setDate(date_retour_prevue.getDate() + 15);
    
    if (!livre_id) {
      return res.status(400).json({ message: 'Livre ID est requis' });
    }

    // Vérifier si le livre est disponible
    const livres = await Livre.findById(livre_id);
    if (!livres || livres.length === 0) {
      return res.status(404).json({ message: 'Livre non trouvé' });
    }
    if (!livres[0].disponibilite) {
      return res.status(400).json({ message: 'Livre non disponible' });
    }

    // Vérifier si l'étudiant a déjà emprunté ce livre
    const empruntsExistants = await Emprunt.findByEtudiantId(etudiant_id);
    const livreDejaEmprunte = empruntsExistants && empruntsExistants.some(emprunt => 
      emprunt.livre_id === livre_id && emprunt.statut === 'en cours'
    );
    
    if (livreDejaEmprunte) {
      return res.status(400).json({ message: 'Vous avez déjà emprunté ce livre' });
    }

    // Créer l'emprunt
    const result = await Emprunt.create({ livre_id, etudiant_id, date_emprunt, date_retour_prevue });
    
    // Mettre à jour la disponibilité du livre
    await Livre.update(livre_id, { disponibilite: false });
    
    res.status(201).json({ message: 'Emprunt créé avec succès', id: result.insertId });
  } catch (error) {
    console.error('Erreur lors de la création de l\'emprunt:', error);
    res.status(500).json({ message: 'Erreur serveur', error: error.message });
  }
};

// Autres fonctions existantes...
exports.getAllEmprunts = async (req, res) => {
  try {
    const results = await Emprunt.findAll();
    res.status(200).json(results);
  } catch (error) {
    res.status(500).json({ message: 'Erreur lors de la récupération des emprunts', error: error.message });
  }
};

exports.getEmpruntsByEtudiantId = async (req, res) => {
  try {
    const { etudiant_id } = req.params;
    const results = await Emprunt.findByEtudiantId(etudiant_id);
    res.status(200).json(results);
  } catch (error) {
    res.status(500).json({ message: 'Erreur lors de la récupération des emprunts', error: error.message });
  }
};

exports.retourEmprunt = async (req, res) => {
  try {
    const { id } = req.params;
    const date_retour_effective = new Date();
    
    const result = await Emprunt.updateRetour(id, date_retour_effective);
    if (result.affectedRows === 0) {
      return res.status(404).json({ message: 'Emprunt non trouvé' });
    }
    
    // Récupérer l'ID du livre
    const empruntResults = await Emprunt.findById(id);
    const livre_id = empruntResults[0].livre_id;
    
    // Vérifier s'il y a des réservations pour ce livre
    const reservationResults = await Reservation.findByLivreId(livre_id);
    
    if (reservationResults.length > 0) {
      // Mettre à jour la première réservation
      const firstReservation = reservationResults[0];
      await Reservation.updateStatut(firstReservation.id, 'traité');
      
      // Le livre reste indisponible car réservé
      await Livre.update(livre_id, { disponibilite: false });
      
      // Calculer la nouvelle date de disponibilité pour les réservations suivantes
      const nouvelleDateDisponible = new Date();
      nouvelleDateDisponible.setDate(nouvelleDateDisponible.getDate() + 15);
      
      // Mettre à jour les autres réservations
      for (let i = 1; i < reservationResults.length; i++) {
        await Reservation.updateDateDisponible(
          reservationResults[i].id,
          nouvelleDateDisponible
        );
        nouvelleDateDisponible.setDate(nouvelleDateDisponible.getDate() + 15);
      }
    } else {
      // Mettre à jour la disponibilité du livre
      await Livre.update(livre_id, { disponibilite: true });
    }
    
    res.status(200).json({ message: 'Livre retourné avec succès' });
  } catch (error) {
    console.error('Erreur lors du retour du livre:', error);
    res.status(500).json({ message: 'Erreur lors du retour du livre', error: error.message });
  }
};

exports.getEmpruntsEnRetard = async (req, res) => {
  try {
    const results = await Emprunt.findEnRetard();
    res.status(200).json(results);
  } catch (error) {
    res.status(500).json({ message: 'Erreur lors de la récupération des emprunts en retard', error: error.message });
  }
};