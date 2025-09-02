<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Inscription - Hôtel</title>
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

    .register-container {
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

    .form-group input, .form-group select {
      width: 100%;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 15px;
      transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .form-group input:focus, .form-group select:focus {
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
      .register-container {
        padding: 25px;
        border-radius: 10px;
      }
    }
  </style>
</head>
<body>
  <div class="register-container">
    <h2>Inscription à l'hôtel</h2>
    <?php
    session_start();
    if (isset($_SESSION['error'])) {//Active les sessions pour stocker des messages temporaires
      echo '<div class="error-message">' . $_SESSION['error'] . '</div>';
      unset($_SESSION['error']);
    }
    if (isset($_SESSION['success'])) {
      echo '<div class="success-message">' . $_SESSION['success'] . ' <a href="Authentification.php">Connectez-vous maintenant</a>.</div>';
    }
    ?>
    <?php if (!isset($_SESSION['success'])): //masque le formulaire une fois l'inscription réussi?>
    <form action="../ControlleurHotel/controlleurAuthentif.php" method="post" onsubmit="return validateForm()">
      <div class="form-group">
        <label for="login">Identifiant</label>
        <input type="text" id="login" name="login" placeholder="Votre login..." required aria-label="Identifiant">
      </div>
      <div class="form-group">
        <label for="password">Mot de passe</label>
        <input type="password" id="password" name="password" placeholder="Votre mot de passe..." required aria-label="Mot de passe">
      </div>
      <div class="form-group">
        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" placeholder="Votre nom..." required aria-label="Nom complet">
      </div>
      <div class="form-group">
        <label for="role">Rôle</label>
        <select id="role" name="role" required aria-label="Sélectionner un rôle">
          <option value="utilisateur">Client</option>
          <option value="admin">Administrateur</option>
        </select>
      </div>
      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="Votre email..." required aria-label="Adresse email">
      </div>
      <div class="form-group">
        <label for="adresse">Adresse</label>
        <input type="text" id="adresse" name="adresse" placeholder="Votre adresse..." aria-label="Adresse">
      </div>
      <div class="form-group">
        <label for="tel">Téléphone</label>
        <input type="tel" id="tel" name="tel" placeholder="Votre téléphone..." aria-label="Numéro de téléphone">
      </div>
      <div class="form-group">
        <input type="submit" class="submit-btn" value="S'inscrire">
      </div>
    </form>
    <?php endif; ?>
    <div class="links">
      <a href="../Vue/Authentification.php">Déjà un compte ? Connexion</a>
      <a href="../Vue/forgot-password.php">Mot de passe oublié ?</a>
    </div>
  </div>
  <script>
    function validateForm() {
      const password = document.getElementById('password').value;
      const email = document.getElementById('email').value;
      const passwordRegex = /^(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

      if (!passwordRegex.test(password)) {
        alert('Le mot de passe doit contenir au moins 8 caractères, une majuscule, un chiffre et un caractère spécial.');
        return false;
      }
      if (!emailRegex.test(email)) {
        alert('Veuillez entrer une adresse email valide.');
        return false;
      }
      return true;
    }
    //L'utilisateur remplit le formulaire.

//JS valide les champs avant envoi.

//Si OK, les données sont envoyées à controlleurAuthentif.php.

//Le contrôleur :

//Enregistre l'utilisateur en base.

//Retourne un message de succès/erreur via $_SESSION.

//La page affiche le résultat et masque le formulaire si succès.


  </script>
</body>
</html>