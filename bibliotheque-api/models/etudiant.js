const db = require('../config/database');

const Etudiant = {
  create: async (etudiant) => {
    const { nom, prenom, email, filiere } = etudiant;
    const query = 'INSERT INTO etudiants (nom, prenom, email, filiere) VALUES (?, ?, ?, ?)';
    const [result] = await db.execute(query, [nom, prenom, email, filiere]);
    return result;
  },

  findAll: async () => {
    const query = 'SELECT * FROM etudiants';
    const [rows] = await db.execute(query);
    return rows;
  },

  findById: async (id) => {
    const query = 'SELECT * FROM etudiants WHERE id = ?';
    const [rows] = await db.execute(query, [id]);
    return rows;
  },

  findByEmail: async (email) => {
    const query = 'SELECT * FROM etudiants WHERE email = ?';
    const [rows] = await db.execute(query, [email]);
    return rows;
  },

  update: async (id, etudiant) => {
    const { nom, prenom, email, filiere } = etudiant;
    const query = 'UPDATE etudiants SET nom = ?, prenom = ?, email = ?, filiere = ? WHERE id = ?';
    const [result] = await db.execute(query, [nom, prenom, email, filiere, id]);
    return result;
  },

  delete: async (id) => {
    const query = 'DELETE FROM etudiants WHERE id = ?';
    const [result] = await db.execute(query, [id]);
    return result;
  }
};

module.exports = Etudiant;