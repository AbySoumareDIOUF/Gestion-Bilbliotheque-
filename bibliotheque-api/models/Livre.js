const db = require('../config/database');

const Livre = {
  create: async (livre) => {
    try {
      const { titre, auteur, annee, isbn } = livre;
      const query = 'INSERT INTO livres (titre, auteur, annee, isbn, disponibilite) VALUES (?, ?, ?, ?, ?)';
      const [result] = await db.execute(query, [titre, auteur, annee, isbn, true]);
      return result;
    } catch (error) {
      console.error('Erreur dans Livre.create:', error);
      throw error;
    }
  },

  findAll: async () => {
    try {
      const query = 'SELECT * FROM livres';
      const [rows] = await db.execute(query);
      return rows || [];
    } catch (error) {
      console.error('Erreur dans Livre.findAll:', error);
      return [];
    }
  },

  findById: async (id) => {
    try {
      const query = 'SELECT * FROM livres WHERE id = ?';
      const [rows] = await db.execute(query, [id]);
      return rows || [];
    } catch (error) {
      console.error('Erreur dans Livre.findById:', error);
      return [];
    }
  },

  update: async (id, livre) => {
    try {
      const { titre, auteur, annee, isbn, disponibilite } = livre;
      const query = 'UPDATE livres SET titre = ?, auteur = ?, annee = ?, isbn = ?, disponibilite = ? WHERE id = ?';
      const [result] = await db.execute(query, [titre, auteur, annee, isbn, disponibilite, id]);
      return result;
    } catch (error) {
      console.error('Erreur dans Livre.update:', error);
      throw error;
    }
  },

  delete: async (id) => {
    try {
      const query = 'DELETE FROM livres WHERE id = ?';
      const [result] = await db.execute(query, [id]);
      return result;
    } catch (error) {
      console.error('Erreur dans Livre.delete:', error);
      throw error;
    }
  }
};

module.exports = Livre;