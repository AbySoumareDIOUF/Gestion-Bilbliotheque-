const db = require('../config/database');

const Emprunt = {
  create: async (emprunt) => {
    try {
      const { livre_id, etudiant_id, date_emprunt, date_retour_prevue } = emprunt;
      const query = 'INSERT INTO emprunts (livre_id, etudiant_id, date_emprunt, date_retour_prevue, statut) VALUES (?, ?, ?, ?, ?)';
      const [result] = await db.execute(query, [livre_id, etudiant_id, date_emprunt, date_retour_prevue, 'en cours']);
      return result;
    } catch (error) {
      console.error('Erreur dans Emprunt.create:', error);
      throw error;
    }
  },

  findAll: async () => {
    try {
      const query = `
        SELECT e.*, l.titre as livre_titre, et.nom as etudiant_nom, et.prenom as etudiant_prenom 
        FROM emprunts e 
        JOIN livres l ON e.livre_id = l.id 
        JOIN etudiants et ON e.etudiant_id = et.id
      `;
      const [rows] = await db.execute(query);
      return rows || [];
    } catch (error) {
      console.error('Erreur dans Emprunt.findAll:', error);
      return [];
    }
  },

  findByEtudiantId: async (etudiant_id) => {
    try {
      const query = `
        SELECT e.*, l.titre as livre_titre 
        FROM emprunts e 
        JOIN livres l ON e.livre_id = l.id 
        WHERE e.etudiant_id = ?
      `;
      const [rows] = await db.execute(query, [etudiant_id]);
      return rows || [];
    } catch (error) {
      console.error('Erreur dans Emprunt.findByEtudiantId:', error);
      return [];
    }
  },

  findById: async (id) => {
    try {
      const query = 'SELECT * FROM emprunts WHERE id = ?';
      const [rows] = await db.execute(query, [id]);
      return rows || [];
    } catch (error) {
      console.error('Erreur dans Emprunt.findById:', error);
      return [];
    }
  },

  findByLivreId: async (livre_id) => {
    try {
      const query = 'SELECT * FROM emprunts WHERE livre_id = ? AND statut = ?';
      const [rows] = await db.execute(query, [livre_id, 'en cours']);
      return rows || [];
    } catch (error) {
      console.error('Erreur dans Emprunt.findByLivreId:', error);
      return [];
    }
  },

  updateRetour: async (id, date_retour_effective) => {
    try {
      const query = 'UPDATE emprunts SET date_retour_effective = ?, statut = ? WHERE id = ?';
      const [result] = await db.execute(query, [date_retour_effective, 'retourné', id]);
      return result;
    } catch (error) {
      console.error('Erreur dans Emprunt.updateRetour:', error);
      throw error;
    }
  },

  findEnRetard: async () => {
    try {
      const query = `
        SELECT e.*, l.titre as livre_titre, et.nom as etudiant_nom, et.prenom as etudiant_prenom 
        FROM emprunts e 
        JOIN livres l ON e.livre_id = l.id 
        JOIN etudiants et ON e.etudiant_id = et.id
        WHERE e.statut = 'en cours' AND e.date_retour_prevue < CURDATE()
      `;
      const [rows] = await db.execute(query);
      return rows || [];
    } catch (error) {
      console.error('Erreur dans Emprunt.findEnRetard:', error);
      return [];
    }
  }
};

module.exports = Emprunt;