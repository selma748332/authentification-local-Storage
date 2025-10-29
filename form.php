<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Connexion</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #eaf2f8, #d6eaf8);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .container {
      background: #ffffff;
      padding: 35px 30px;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
      width: 350px;
      text-align: center;
      animation: fadeIn 0.6s ease-in-out;
    }

    h2 {
      margin-bottom: 25px;
      color: #2c3e50;
      font-size: 22px;
      letter-spacing: 0.5px;
    }

    label {
      display: block;
      text-align: left;
      margin: 12px 0 6px;
      font-weight: 600;
      color: #34495e;
      font-size: 14px;
    }

    input[type="text"],
    input[type="password"] {
      width: 100%;
      padding: 12px;
      border: 1px solid #dcdde1;
      border-radius: 6px;
      outline: none;
      margin-bottom: 18px;
      font-size: 14px;
      transition: 0.3s;
    }

    input[type="text"]:focus,
    input[type="password"]:focus {
      border-color: #3498db;
      box-shadow: 0 0 6px rgba(52, 152, 219, 0.4);
    }

    button {
      background: linear-gradient(135deg, #3498db, #2980b9);
      color: #fff;
      padding: 13px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      width: 100%;
      font-size: 16px;
      font-weight: 600;
      transition: all 0.3s ease;
    }

    button:hover {
      background: linear-gradient(135deg, #2980b9, #1f6391);
      transform: translateY(-1px);
      box-shadow: 0 4px 10px rgba(41, 128, 185, 0.3);
    }

    p {
      margin-top: 18px;
      font-size: 14px;
      color: #555;
    }

    a {
      color: #3498db;
      text-decoration: none;
      font-weight: 600;
      transition: color 0.3s ease;
    }

    a:hover {
      text-decoration: underline;
      color: #1f6391;
    }

    .error {
      background: #fdecea;
      color: #e74c3c;
      border: 1px solid #f5b7b1;
      padding: 10px;
      border-radius: 6px;
      font-size: 14px;
      margin-bottom: 18px;
      text-align: left;
    }

    .success {
      background: #eafaf1;
      color: #27ae60;
      border: 1px solid #a9dfbf;
      padding: 10px;
      border-radius: 6px;
      font-size: 14px;
      margin-bottom: 18px;
      text-align: left;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(15px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Connexion</h2>

    <div id="message"></div>

    <form id="loginForm">
      <label for="id">Nom d'utilisateur :</label>
      <input type="text" name="id" id="id" required>

      <label for="pwd">Mot de passe :</label>
      <input type="password" name="pwd" id="pwd" required>

      <button type="submit">Se connecter</button>
    </form>

    <p><a href="register.php">Créer un compte</a></p>
  </div>

  <script>
    document.getElementById('loginForm').addEventListener('submit', function(e) {
      e.preventDefault();
      
      const username = document.getElementById('id').value;
      const password = document.getElementById('pwd').value;
      
      // Récupérer les utilisateurs du localStorage
      const users = JSON.parse(localStorage.getItem('app_users') || '[]');
      
      // Vérifier les identifiants
      const user = users.find(u => u.username === username && u.password === password);
      
      if (user) {
        // Connexion réussie
        const token = generateToken();
        const expiry = Date.now() + (15 * 24 * 60 * 60 * 1000); // 15 jours
        
        // Stocker session dans localStorage
        localStorage.setItem('auth_token', token);
        localStorage.setItem('username', username);
        localStorage.setItem('token_expiry', expiry);
        
        // Rediriger vers la page protégée
        window.location.href = 'script2.php';
      } else {
        document.getElementById('message').innerHTML = 
          '<p class="error">Identifiant ou mot de passe incorrect.</p>';
      }
    });
    
    function generateToken() {
      return 'token_' + Math.random().toString(36).substr(2) + Date.now().toString(36);
    }
    
    // Vérifier si déjà connecté
    if (localStorage.getItem('auth_token') && localStorage.getItem('username')) {
      const expiry = localStorage.getItem('token_expiry');
      if (expiry && Date.now() < parseInt(expiry)) {
        window.location.href = 'script2.php';
      }
    }
  </script>
</body>
</html>