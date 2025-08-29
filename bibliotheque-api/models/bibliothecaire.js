const db = require('../config/database');

const Bibliothecaire = {
  create: async (bibliothecaire) => {
    const { nom, prenom, date_naissance, lieu_naissance, adresse, numero_carte_identite, date_embauche, matricule, email } = bibliothecaire;
    const query = 'INSERT INTO bibliothecaires (nom, prenom, date_naissance, lieu_naissance, adresse, numero_carte_identite, date_embauche, matricule, email) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)';
    const [result] = await db.execute(query, [nom, prenom, date_naissance, lieu_naissance, adresse, numero_carte_identite, date_embauche, matricule, email]);
    return result;
  },

  findByEmail: async (email) => {
    const query = 'SELECT * FROM bibliothecaires WHERE email = ?';
    const [rows] = await db.execute(query, [email]);
    return rows;
  },

  findAll: async () => {
    const query = 'SELECT * FROM bibliothecaires';
    const [rows] = await db.execute(query);
    return rows;
  },

  findById: async (id) => {
    const query = 'SELECT * FROM bibliothecaires WHERE id = ?';
    const [rows] = await db.execute(query, [id]);
    return rows;
  },

  update: async (id, bibliothecaire) => {
    const { nom, prenom, date_naissance, lieu_naissance, adresse, numero_carte_identite, date_embauche, matricule } = bibliothecaire;
    const query = 'UPDATE bibliothecaires SET nom = ?, prenom = ?, date_naissance = ?, lieu_naissance = ?, adresse = ?, numero_carte_identite = ?, date_embauche = ?, matricule = ? WHERE id = ?';
    const [result] = await db.execute(query, [nom, prenom, date_naissance, lieu_naissance, adresse, numero_carte_identite, date_embauche, matricule, id]);
    return result;
  },

  delete: async (id) => {
    const query = 'DELETE FROM bibliothecaires WHERE id = ?';
    const [result] = await db.execute(query, [id]);
    return result;
  }
};

module.exports = Bibliothecaire;