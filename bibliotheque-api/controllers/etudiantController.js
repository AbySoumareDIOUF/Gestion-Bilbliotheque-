const Etudiant = require('../models/etudiant');

exports.createEtudiant = (req, res) => {
  const { nom, prenom, email, filiere } = req.body;
  
  if (!nom || !prenom || !email || !filiere) {
    return res.status(400).json({ message: 'Tous les champs sont requis' });
  }

  Etudiant.create({ nom, prenom, email, filiere }, (err, results) => {
    if (err) {
      return res.status(500).json({ message: 'Erreur lors de la création de l\'étudiant', error: err });
    }
    res.status(201).json({ message: 'Étudiant créé avec succès', id: results.insertId });
  });
};

exports.getAllEtudiants = (req, res) => {
  Etudiant.findAll((err, results) => {
    if (err) {
      return res.status(500).json({ message: 'Erreur lors de la récupération des étudiants', error: err });
    }
    res.status(200).json(results);
  });
};

exports.getEtudiantById = (req, res) => {
  const { id } = req.params;
  
  Etudiant.findById(id, (err, results) => {
    if (err) {
      return res.status(500).json({ message: 'Erreur lors de la récupération de l\'étudiant', error: err });
    }
    if (results.length === 0) {
      return res.status(404).json({ message: 'Étudiant non trouvé' });
    }
    res.status(200).json(results[0]);
  });
};

exports.updateEtudiant = (req, res) => {
  const { id } = req.params;
  const { nom, prenom, email, filiere } = req.body;
  
  Etudiant.update(id, { nom, prenom, email, filiere }, (err, results) => {
    if (err) {
      return res.status(500).json({ message: 'Erreur lors de la mise à jour de l\'étudiant', error: err });
    }
    if (results.affectedRows === 0) {
      return res.status(404).json({ message: 'Étudiant non trouvé' });
    }
    res.status(200).json({ message: 'Étudiant mis à jour avec succès' });
  });
};

exports.deleteEtudiant = (req, res) => {
  const { id } = req.params;
  
  Etudiant.delete(id, (err, results) => {
    if (err) {
      return res.status(500).json({ message: 'Erreur lors de la suppression de l\'étudiant', error: err });
    }
    if (results.affectedRows === 0) {
      return res.status(404).json({ message: 'Étudiant non trouvé' });
    }
    res.status(200).json({ message: 'Étudiant supprimé avec succès' });
  });
};