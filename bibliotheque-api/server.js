const express = require('express');
const bodyParser = require('body-parser');
const cors = require('cors');
require('dotenv').config();

const app = express();
const port = process.env.PORT || 3000;

// Middleware
app.use(cors({
  origin: 'http://localhost',
  credentials: true
}));
app.use(bodyParser.json());
app.use(bodyParser.urlencoded({ extended: true }));

// Routes
app.use('/api/auth', require('./routes/auth'));
app.use('/api/livres', require('./routes/livres'));
app.use('/api/etudiants', require('./routes/etudiants'));
app.use('/api/emprunts', require('./routes/emprunts'));
app.use('/api/reservations', require('./routes/reservations'));

// Middleware de logging pour le débogage
app.use((req, res, next) => {
  console.log(`${new Date().toISOString()} - ${req.method} ${req.path}`);
  next();
});

// Gestion des erreurs
app.use((err, req, res, next) => {
  console.error(err.stack);
  res.status(500).json({ message: 'Quelque chose s\'est mal passé!', error: err.message });
});

// Route par défaut
app.get('/', (req, res) => {
  res.json({ message: 'Bienvenue dans l\'API de gestion de bibliothèque universitaire' });
});

// Route de santé pour vérifier que l'API fonctionne
app.get('/api/health', (req, res) => {
  res.json({ status: 'OK', timestamp: new Date().toISOString() });
});

app.listen(port, () => {
  console.log(`Serveur démarré sur le port ${port}`);
});