// Adresse de base de l'API PHP (le dossier public du back-end).
export const API_BASE_URL = "http://localhost/projet%20fil%20rouge/BackEnd/public";

// Point d'entrée unique pour tous les appels à l'API.
// route : le nom de la route côté PHP, ex. "login", "register"
// options : les options fetch habituelles (method, body...)
export async function apiRequest(route, options = {}) {
  const response = await fetch(`${API_BASE_URL}/index.php?route=${route}`, {
    headers: { "Content-Type": "application/json" },
    ...options,
  });

  // Le back répond toujours en JSON, même en cas d'erreur.
  const data = await response.json();

  // Si le code HTTP n'est pas un succès (404, 401, 500...),
  // on lève une erreur avec le message renvoyé par le PHP.
  if (!response.ok) {
    throw new Error(data.message || "Erreur lors de l'appel à l'API");
  }

  return data;
}