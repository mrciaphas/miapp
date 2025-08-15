require('dotenv').config();
const express = require('express');
const mysql = require('mysql2/promise');
const bcrypt = require('bcrypt');
const fetch = require('node-fetch');
const bodyParser = require('body-parser');

const app = express();
app.use(bodyParser.urlencoded({ extended: true }));

// Conexión MySQL con pool
const pool = mysql.createPool({
  host: process.env.DB_HOST || 'localhost',
  user: process.env.DB_USER || 'root',
  password: process.env.DB_PASS || '',
  database: process.env.DB_NAME || 'miappdb',
  waitForConnections: true,
  connectionLimit: 10,
  queueLimit: 0
});

// Ruta registro
app.post('/register', async (req, res) => {
  const { email, password, 'g-recaptcha-response': captcha } = req.body;

  if (!captcha) {
    return res.status(400).send('Por favor completa el captcha');
  }

  // Validar captcha con Google
  const secretKey = process.env.RECAPTCHA_SECRET;
  const response = await fetch(`https://www.google.com/recaptcha/api/siteverify?secret=${secretKey}&response=${captcha}`, {
    method: 'POST'
  });
  const data = await response.json();

  if (!data.success) {
    return res.status(400).send('Captcha inválido');
  }

  try {
    const [rows] = await pool.query('SELECT * FROM usuarios WHERE email = ?', [email]);
    if (rows.length > 0) {
      return res.status(400).send('El correo ya está registrado');
    }

    const hashedPassword = await bcrypt.hash(password, 10);
    await pool.query('INSERT INTO usuarios (email, password) VALUES (?, ?)', [email, hashedPassword]);

    res.send('Usuario registrado correctamente');
  } catch (err) {
    console.error(err);
    res.status(500).send('Error en el servidor');
  }
});

// Ruta login
app.post('/login', async (req, res) => {
  const { email, password } = req.body;

  try {
    const [rows] = await pool.query('SELECT * FROM usuarios WHERE email = ?', [email]);
    if (rows.length === 0) {
      return res.status(400).send('Usuario no encontrado');
    }

    const user = rows[0];
    const isMatch = await bcrypt.compare(password, user.password);
    if (!isMatch) {
      return res.status(400).send('Contraseña incorrecta');
    }

    // Aquí deberías crear sesión o token JWT, para simplicidad respondemos ok
    res.send('Inicio de sesión exitoso');
  } catch (err) {
    console.error(err);
    res.status(500).send('Error en el servidor');
  }
});

app.listen(3000, () => {
  console.log('Servidor escuchando en puerto 3000');
});

