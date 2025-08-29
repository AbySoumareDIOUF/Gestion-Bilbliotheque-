const db = require('../config/database');

const Utilisateur = {
  create: async (utilisateur) => {
    const { email, mot_de_passe, role } = utilisateur;
    const query = 'INSERT INTO utilisateurs (email, mot_de_passe, role) VALUES (?, ?, ?)';
    const [result] = await db.execute(query, [email, mot_de_passe, role]);
    return result;
  },

  findByEmail: async (email) => {
    const query = 'SELECT * FROM utilisateurs WHERE email = ?';
    const [rows] = await db.execute(query, [email]);
    return rows;
  },

  findById: async (id) => {
    const query = 'SELECT * FROM utilisateurs WHERE id = ?';
    const [rows] = await db.execute(query, [id]);
    return rows;
  },

  update: async (id, utilisateur) => {
    const { email, mot_de_passe, role } = utilisateur;
    const query = 'UPDATE utilisateurs SET email = ?, mot_de_passe = ?, role = ? WHERE id = ?';
    const [result] = await db.execute(query, [email, mot_de_passe, role, id]);
    return result;
  },

  delete: async (id) => {
    const query = 'DELETE FROM utilisateurs WHERE id = ?';
    const [result] = await db.execute(query, [id]);
    return result;
  }
};

module.exports = Utilisateur;