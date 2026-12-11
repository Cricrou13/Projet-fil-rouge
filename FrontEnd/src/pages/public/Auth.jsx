import React, { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { useAuth } from '../../context/AuthContext';
import { API_BASE_URL } from '../../config/api';
import { METIERS_SELECT } from '../../data/metiers';
import './Auth.scss';
import { apiRequest } from '../../config/api';

export default function Auth() {
  const { loginClient, loginPro } = useAuth();
  const navigate = useNavigate();

  // État pour savoir quel onglet est actif : 'login' ou 'register'
  const [activeTab, setActiveTab] = useState('login');

  // États pour le formulaire de connexion
  const [loginData, setLoginData] = useState({ email: '', password: '' });

  // États pour le formulaire d'inscription
  const [registerData, setRegisterData] = useState({
    nom: '',
    prenom: '',
    email: '',
    password: '',
    telephone: '',
    role: 'client',
    metier: '',
    adresse_facturation: '',
    code_postal: '',
    ville: '',
  });

  const [message, setMessage] = useState('');
  const [error, setError] = useState('');

  // Gestion des changements pour la connexion
  const handleLoginChange = (e) => {
    setLoginData({ ...loginData, [e.target.name]: e.target.value });
  };

  // Gestion des changements pour l'inscription
  const handleRegisterChange = (e) => {
    setRegisterData({ ...registerData, [e.target.name]: e.target.value });
  };

  // Soumission de la connexion (UNIQUE DECLARATION)
 const handleLoginSubmit = async (e) => {
  e.preventDefault();
  setMessage('');
  setError('');

  try {
    const data = await apiRequest('login', {
      method: 'POST',
      body: JSON.stringify(loginData),
    });

    setMessage('Connexion réussie ! Redirection en cours...');

    if (data.user.role === 'artisan') {
      loginPro(data.user);
      navigate('/pro/tableau-de-bord');
    } else {
      loginClient(data.user);
      navigate('/mes-rendez-vous');
    }
  } catch (err) {
    setError(err.message);
  }
};
  // Soumission de l'inscription
  const handleRegisterSubmit = async (e) => {
    e.preventDefault();
    setMessage('');
    setError('');

    try {
      await apiRequest('register', {
        method: 'POST',
        body: JSON.stringify(registerData),
      });

      setMessage('Inscription réussie ! Vous pouvez vous connecter.');
      setTimeout(() => {
      setActiveTab('login');
      setMessage('');
        }, 1500);
      } catch (err) {
        setError(err.message);
}
  };

  return (
    <main className="auth-page">
      <div className="auth-card">
        {/* En-tête avec les onglets */}
        <div className="auth-tabs">
          <button
            type="button"
            className={`tab-btn ${activeTab === 'login' ? 'active' : ''}`}
            onClick={() => { setActiveTab('login'); setMessage(''); setError(''); }}
          >
            Connexion
          </button>
          <button
            type="button"
            className={`tab-btn ${activeTab === 'register' ? 'active' : ''}`}
            onClick={() => { setActiveTab('register'); setMessage(''); setError(''); }}
          >
            Inscription
          </button>
        </div>

        <div className="auth-content">
          <h1>InfinTime - <span>{activeTab === 'login' ? 'Connexion' : 'Inscription'}</span></h1>

          {message && <div className="alert-message success">{message}</div>}
          {error && <div className="alert-message error">{error}</div>}

          {/* Formulaire de Connexion */}
          {activeTab === 'login' && (
            <form onSubmit={handleLoginSubmit} className="auth-form">
              <input
                type="email"
                name="email"
                aria-label="Adresse email"
                placeholder="Adresse email"
                value={loginData.email}
                onChange={handleLoginChange}
                required
              />
              <input
                type="password"
                name="password"
                aria-label="Mot de passe"
                placeholder="Mot de passe"
                value={loginData.password}
                onChange={handleLoginChange}
                required
              />
              <button type="submit" className="btn-submit">Se connecter</button>
            </form>
          )}

          {/* Formulaire d'Inscription */}
          {activeTab === 'register' && (
            <form onSubmit={handleRegisterSubmit} className="auth-form">
              <input
                type="text"
                name="nom"
                aria-label="Nom"
                placeholder="Nom"
                value={registerData.nom}
                onChange={handleRegisterChange}
                required
              />
              <input
                type="text"
                name="prenom"
                aria-label="Prénom"
                placeholder="Prénom"
                value={registerData.prenom}
                onChange={handleRegisterChange}
                required
              />
              <input
                type="email"
                name="email"
                aria-label="Email"
                placeholder="Email"
                value={registerData.email}
                onChange={handleRegisterChange}
                required
              />
              <input
                type="password"
                name="password"
                aria-label="Mot de passe"
                placeholder="Mot de passe"
                value={registerData.password}
                onChange={handleRegisterChange}
                required
              />
              <input
                type="tel"
                name="telephone"
                aria-label="Téléphone"
                placeholder="Téléphone"
                value={registerData.telephone}
                onChange={handleRegisterChange}
              />
              <select
                name="role"
                aria-label="Rôle"
                value={registerData.role}
                onChange={handleRegisterChange}
              >
                <option value="client">Client</option>
                <option value="artisan">Artisan</option>
              </select>
              {registerData.role === 'artisan' && (
                <select
                  name="metier"
                  aria-label="Métier"
                  value={registerData.metier}
                  onChange={handleRegisterChange}
                  required
                >
                  <option value="" disabled>Votre métier</option>
                  {METIERS_SELECT.map((metier) => (
                    <option key={metier.value} value={metier.value}>
                      {metier.label}
                    </option>
                  ))}
                </select>
              )}
              <input
                type="text"
                name="adresse_facturation"
                aria-label="Adresse"
                placeholder="Adresse"
                value={registerData.adresse_facturation}
                onChange={handleRegisterChange}
              />
              <input
                type="text"
                name="code_postal"
                aria-label="Code postal"
                placeholder="Code postal"
                value={registerData.code_postal}
                onChange={handleRegisterChange}
              />
              <input
                type="text"
                name="ville"
                aria-label="Ville"
                placeholder="Ville"
                value={registerData.ville}
                onChange={handleRegisterChange}
              />
              <button type="submit" className="btn-submit">S'inscrire</button>
            </form>
          )}
        </div>
      </div>
    </main>
  );
}