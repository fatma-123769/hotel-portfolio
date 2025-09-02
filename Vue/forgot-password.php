<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Réinitialisation du mot de passe - Hôtel</title>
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

    .reset-container {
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

    .success-message a {
      color: #007bff;
      text-decoration: none;
    }

    .success-message a:hover {
      text-decoration: underline;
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
      .reset-container {
        padding: 25px;
        border-radius: 10px;
      }
    }
  </style>
</head>
<body>
  <div class="reset-container">
    <h2>Nouveau mot de passe</h2>
    
    <?php
    session_start();
    if (isset($_SESSION['error'])) {
        echo '<div class="error-message">' . $_SESSION['error'] . '</div>';
        unset($_SESSION['error']);
    }
    if (isset($_SESSION['success'])) {
        echo '<div class="success-message">' . $_SESSION['success'] . ' <a href="Authentification.php">Connectez-vous maintenant</a>.</div>';
    }
    ?>
    
    <?php if (!isset($_SESSION['success'])): //Masquent le formulaire une fois la réinitialisation réussie?>
    <form action="../ControlleurHotel/controlleurResetPassword.php" method="post" onsubmit="return validateForm()">
      <input type="hidden" name="token" value="<?php echo htmlspecialchars($_GET['token'] ?? ''); //Vérifié côté serveur pour confirmer que la demande de réinitialisation est légitime.

//htmlspecialchars() empêche les attaques XSS.?>">
      <div class="form-group">
        <label for="password">Nouveau mot de passe</label>
        <input type="password" id="password" name="password" placeholder="Votre nouveau mot de passe..." required aria-label="Nouveau mot de passe">
      </div>
      <div class="form-group">
        <label for="confirm_password">Confirmer le mot de passe</label>
        <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirmez votre mot de passe..." required aria-label="Confirmation du mot de passe">
      </div>
      <div class="form-group">
        <input type="submit" class="submit-btn" value="Réinitialiser le mot de passe">
      </div>
    </form>
    <?php endif; ?>
    
    <div class="links">
      <a href="../Vue/Authentification.php">Retour à la connexion</a>
      <a href="../Vue/register.php">Créer un compte</a>
    </div>
  </div>
  
  <script>
    function validateForm() {
      const password = document.getElementById('password').value;
      const confirmPassword = document.getElementById('confirm_password').value;
      const passwordRegex = /^(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;

      if (password !== confirmPassword) {
        alert('Les mots de passe ne correspondent pas.');
        return false;
      }
      if (!passwordRegex.test(password)) {
        alert('Le mot de passe doit contenir au moins 8 caractères, une majuscule, un chiffre et un caractère spécial.');
        return false;
      }
      return true;
    }
    //Validation côté client (JS) pour une expérience utilisateur rapide.

//Token sécurisé pour éviter les réinitialisations frauduleuses.

//Messages clairs (erreurs en rouge, succès en vert).

// Améliorations Recommandées
//Validation côté serveur renforcée :

//Vérifier que le token existe en base de données avant de traiter la demande.

//Hachage du mot de passe :

//Le contrôleur doit utiliser password_hash() avant stockage.

//Protection CSRF :

//Ajouter un token supplémentaire dans le formulaire
  </script>
</body>
</html>