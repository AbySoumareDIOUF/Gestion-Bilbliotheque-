const db = require('../config/database');

exports.getAllLivres = async (req, res) => {
  try {
    const query = 'SELECT * FROM livres';
    const [rows] = await db.execute(query);
    res.status(200).json(rows);
  } catch (error) {
    console.error('Erreur lors de la récupération des livres:', error);
    res.status(500).json({ message: 'Erreur lors de la récupération des livres', error: error.message });
  }
};

// Gardez les autres méthodes telles quelles pour le moment
exports.createLivre = (req, res) => {
  const { titre, auteur, annee, isbn } = req.body;
  
  if (!titre || !auteur || !annee || !isbn) {
    return res.status(400).json({ message: 'Tous les champs sont requis' });
  }

  const query = 'INSERT INTO livres (titre, auteur, annee, isbn, disponibilite) VALUES (?, ?, ?, ?, ?)';
  db.execute(query, [titre, auteur, annee, isbn, true], (err, results) => {
    if (err) {
      return res.status(500).json({ message: 'Erreur lors de la création du livre', error: err });
    }
    res.status(201).json({ message: 'Livre créé avec succès', id: results.insertId });
  });
};


exports.getLivreById = (req, res) => {
  const { id } = req.params;
  
  Livre.findById(id, (err, results) => {
    if (err) {
      return res.status(500).json({ message: 'Erreur lors de la récupération du livre', error: err });
    }
    if (results.length === 0) {
      return res.status(404).json({ message: 'Livre non trouvé' });
    }
    res.status(200).json(results[0]);
  });
};

exports.updateLivre = async (req, res) => {
  try {
    const { id } = req.params;
    const { titre, auteur, annee, isbn } = req.body;
    
    // Vérifier si le livre est emprunté
    const emprunts = await Emprunt.findByLivreId(id);
    const empruntEnCours = emprunts.find(e => e.statut === 'en cours');
    
    // La disponibilité ne peut pas être modifiée manuellement si le livre est emprunté
    const disponibilite = !empruntEnCours;
    
    const result = await Livre.update(id, { titre, auteur, annee, isbn, disponibilite });
    
    if (result.affectedRows === 0) {
      return res.status(404).json({ message: 'Livre non trouvé' });
    }
    
    res.status(200).json({ message: 'Livre mis à jour avec succès' });
  } catch (error) {
    res.status(500).json({ message: 'Erreur lors de la mise à jour du livre', error: error.message });
  }
};
exports.deleteLivre = (req, res) => {
  const { id } = req.params;
  
  Livre.delete(id, (err, results) => {
    if (err) {
      return res.status(500).json({ message: 'Erreur lors de la suppression du livre', error: err });
    }
    if (results.affectedRows === 0) {
      return res.status(404).json({ message: 'Livre non trouvé' });
    }
    res.status(200).json({ message: 'Livre supprimé avec succès' });
  });
};