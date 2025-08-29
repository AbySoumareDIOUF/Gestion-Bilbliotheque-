const mysql = require('mysql2');
require('dotenv').config();

// Configuration de la connexion
const dbConfig = {
  host: process.env.DB_HOST || 'localhost',
  user: process.env.DB_USER || 'root',
  password: process.env.DB_PASSWORD || '',
  database: process.env.DB_NAME || 'bibliotheque_universitaire',
  waitForConnections: true,
  connectionLimit: 10,
  queueLimit: 0,
  reconnect: true
};

// Créer un pool de connexions
const pool = mysql.createPool(dbConfig);

// Test de connexion
pool.getConnection((err, connection) => {
  if (err) {
    console.error('Erreur de connexion à la base de données:', err.message);
    
    // Suggestions de dépannage
    if (err.code === 'ECONNREFUSED') {
      console.log('\nConseils de dépannage:');
      console.log('1. Vérifiez que MySQL est démarré');
      console.log('2. Vérifiez les identifiants dans le fichier .env');
      console.log('3. Vérifiez que la base de données existe');
    }
  } else {
    console.log('Connecté à la base de données MySQL');
    connection.release();
  }
});

// Gestionnaire d'événements pour les erreurs de connexion
pool.on('error', (err) => {
  console.error('Erreur de base de données:', err.message);
  if (err.code === 'PROTOCOL_CONNECTION_LOST') {
    console.log('La connexion à la base de données a été perdue');
  } else {
    throw err;
  }
});

module.exports = pool.promise();