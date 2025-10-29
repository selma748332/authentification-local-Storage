<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Espace protégé</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-100">
  <div class="container mx-auto px-4 py-12">
    <div class="max-w-md mx-auto bg-white rounded-xl shadow-lg p-8">
      <div class="text-center" id="content">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto"></div>
        <p class="mt-4 text-gray-600">Vérification de la session...</p>
      </div>
    </div>
  </div>

  <script>
    // Vérifier la connexion
    const authToken = localStorage.getItem('auth_token');
    const username = localStorage.getItem('username');
    const expiry = localStorage.getItem('token_expiry');

    if (authToken && username && expiry && Date.now() < parseInt(expiry)) {
      // Utilisateur connecté - afficher le contenu
      const expiryDate = new Date(parseInt(expiry));
      
      document.getElementById('content').innerHTML = `
        <div class="bg-blue-100 p-4 rounded-full w-16 h-16 mx-auto mb-6 flex items-center justify-center">
          <span class="text-blue-600 text-2xl">🔒</span>
        </div>
        
        <h2 class="text-2xl font-bold text-gray-800 mb-2">
          Bienvenue, <span class="text-blue-600">${username}</span> !
        </h2>
        
        <p class="text-gray-600 mb-8">Vous êtes connecté à votre espace sécurisé.</p>
        
        <button onclick="logout()" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-full transition-colors">
          Se déconnecter
        </button>
        
        <div class="mt-8 pt-6 border-t border-gray-200">
          <p class="text-sm text-gray-500">
            Session active jusqu'au ${expiryDate.toLocaleDateString('fr-FR')} à ${expiryDate.toLocaleTimeString('fr-FR', {hour: '2-digit', minute:'2-digit'})}
          </p>
          <p class="text-xs text-gray-400 mt-2">
            🔐 Connexion sauvegardée dans le navigateur
          </p>
        </div>
      `;
    } else {
      // Pas connecté - rediriger
      localStorage.removeItem('auth_token');
      localStorage.removeItem('username');
      localStorage.removeItem('token_expiry');
      window.location.href = 'form.php';
    }

    function logout() {
      localStorage.removeItem('auth_token');
      localStorage.removeItem('username');
      localStorage.removeItem('token_expiry');
      window.location.href = 'form.php';
    }
  </script>
</body>
</html>