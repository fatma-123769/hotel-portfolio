<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Connexion - Hôtel</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(to right, #f0f4f8, #e6f0f5);
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      color: #333;
    }

    .login-container {
      background-color: #ffffff;
      padding: 40px;
      border-radius: 16px;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 400px;
      animation: fadeIn 0.6s ease-out;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    h2 {
      text-align: center;
      color: #2c3e50;
      margin-bottom: 30px;
      font-weight: 600;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-group label {
      display: block;
      margin-bottom: 8px;
      font-weight: 500;
      color: #444;
    }

    .form-group input {
      width: 100%;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 15px;
      transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .form-group input:focus {
      border-color: #007bff;
      outline: none;
      box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
    }

    .submit-btn {
      width: 100%;
      padding: 14px;
      background-color: #007bff;
      color: white;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-size: 16px;
      font-weight: 500;
      transition: background-color 0.3s ease, transform 0.3s ease;
    }

    .submit-btn:hover {
      background-color: #0056b3;
      transform: scale(1.02);
    }

    .error-message,
    .success-message {
      text-align: center;
      padding: 12px;
      margin-bottom: 20px;
      border-radius: 8px;
      font-size: 14px;
    }

    .error-message {
      background-color: #fbeaea;
      color: #d32f2f;
      border: 1px solid #f5c6cb;
    }

    .success-message {
      background-color: #e6f4ea;
      color: #2e7d32;
      border: 1px solid #c8e6c9;
    }

    .links {
      text-align: center;
      margin-top: 20px;
    }

    .links a {
      color: #007bff;
      text-decoration: none;
      margin: 0 10px;
    }

    .links a:hover {
      text-decoration: underline;
    }

    @media (max-width: 480px) {
      .login-container {
        padding: 25px;
        border-radius: 10px;
      }
    }
  </style>
</head>
<body>
  <div class="login-container">
    <h2>Connexion à l'hôtel</h2>
    <?php
    session_start();//Stocker des données temporaires côté serveur (ex: messages d'erreur, infos utilisateur). Maintenir l'état entre différentes pages (ex: garder un utilisateur connecté).Après une redirection, les données POST sont perdues.
    
    
    if (isset($_SESSION['error'])) {
      echo '<div class="error-message">' . $_SESSION['error'] . '</div>';
      unset($_SESSION['error']);
    }
    if (isset($_SESSION['success'])) {
      echo '<div class="success-message">' . $_SESSION['success'] . '</div>';
      unset($_SESSION['success']);
    }
    ?>
    <form action="../ControlleurHotel/controlleurAuthentif.php" method="post">
      <div class="form-group">
        <label for="login">Identifiant</label>
        <input type="text" id="login" name="login" placeholder="Votre login..."  aria-label="Identifiant">
      </div>
      <div class="form-group">
        <label for="password">Mot de passe</label>
        <input type="password" id="password" name="password" placeholder="Votre mot de passe..."  aria-label="Mot de passe">
      </div>
      <div class="form-group">
        <input type="submit" class="submit-btn" value="Se connecter">
      </div>
    </form>
    <div class="links">
      <a href="../Vue/forgot-password.php">Mot de passe oublié ?</a>
      <a href="../Vue/register.php"> Créer un compte</a>
    </div>
  </div>
</body>
</html>