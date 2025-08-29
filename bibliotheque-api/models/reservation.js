const db = require('../config/database');

const Reservation = {
  create: async (reservation) => {
    const { livre_id, etudiant_id, date_reservation, date_disponible } = reservation;
    const query = 'INSERT INTO reservations (livre_id, etudiant_id, date_reservation, date_disponible, statut) VALUES (?, ?, ?, ?, ?)';
    const [result] = await db.execute(query, [livre_id, etudiant_id, date_reservation, date_disponible, 'active']);
    return result;
  },

  findAll: async () => {
    const query = `
      SELECT r.*, l.titre as livre_titre, et.nom as etudiant_nom, et.prenom as etudiant_prenom 
      FROM reservations r 
      JOIN livres l ON r.livre_id = l.id 
      JOIN etudiants et ON r.etudiant_id = et.id
    `;
    const [rows] = await db.execute(query);
    return rows;
  },

  findById: async (id) => {
    const query = `
      SELECT r.*, l.titre as livre_titre 
      FROM reservations r 
      JOIN livres l ON r.livre_id = l.id 
      WHERE r.id = ?
    `;
    const [rows] = await db.execute(query, [id]);
    return rows;
  },

  findByLivreId: async (livre_id) => {
    const query = `
      SELECT r.*, et.nom as etudiant_nom, et.prenom as etudiant_prenom 
      FROM reservations r 
      JOIN etudiants et ON r.etudiant_id = et.id
      WHERE r.livre_id = ? AND r.statut = 'active'
      ORDER BY r.date_reservation ASC
    `;
    const [rows] = await db.execute(query, [livre_id]);
    return rows;
  },

  findByEtudiantId: async (etudiant_id) => {
    const query = `
      SELECT r.*, l.titre as livre_titre 
      FROM reservations r 
      JOIN livres l ON r.livre_id = l.id 
      WHERE r.etudiant_id = ?
    `;
    const [rows] = await db.execute(query, [etudiant_id]);
    return rows;
  },

  updateStatut: async (id, statut) => {
    const query = 'UPDATE reservations SET statut = ? WHERE id = ?';
    const [result] = await db.execute(query, [statut, id]);
    return result;
  },
updateDateDisponible: async (id, date_disponible) => {
  const query = 'UPDATE reservations SET date_disponible = ? WHERE id = ?';
  const [result] = await db.execute(query, [date_disponible, id]);
  return result;
}
};

module.exports = Reservation;