<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Inscription</title>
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
    input[type="email"],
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
    input[type="email"]:focus,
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
    <h2>Créer un compte</h2>

    <div id="message"></div>

    <form id="registerForm">
      <label for="username">Nom d'utilisateur :</label>
      <input type="text" name="username" id="username" required>

      <label for="email">Email :</label>
      <input type="email" name="email" id="email">

      <label for="password">Mot de passe :</label>
      <input type="password" name="password" id="password" required>

      <button type="submit">S'inscrire</button>
    </form>

    <p><a href="form.php">Déjà un compte ? Se connecter</a></p>
  </div>

  <script>
    document.getElementById('registerForm').addEventListener('submit', function(e) {
      e.preventDefault();
      
      const username = document.getElementById('username').value;
      const email = document.getElementById('email').value;
      const password = document.getElementById('password').value;
      
      // Récupérer les utilisateurs existants
      const users = JSON.parse(localStorage.getItem('app_users') || '[]');
      
      // Vérifier si l'utilisateur existe déjà
      const userExists = users.some(u => u.username === username);
      
      if (userExists) {
        document.getElementById('message').innerHTML = 
          '<p class="error">Ce nom d\'utilisateur est déjà pris.</p>';
        return;
      }
      
      // Ajouter le nouvel utilisateur
      users.push({
        username: username,
        email: email,
        password: password,
        created_at: new Date().toISOString()
      });
      
      // Sauvegarder dans localStorage
      localStorage.setItem('app_users', JSON.stringify(users));
      
      document.getElementById('message').innerHTML = 
        '<p class="success">Inscription réussie ! Redirection...</p>';
      
      // Rediriger après 2 secondes
      setTimeout(() => {
        window.location.href = 'form.php';
      }, 2000);
    });
  </script>
</body>
</html>