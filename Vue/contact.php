
<?php
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Contactez l'Hôtel Étoile à Sfax, Tunisie, pour toute question ou réservation.">
  <meta name="keywords" content="hôtel Sfax, contact, Hôtel Étoile, Tunisie">
  <title>Contact - Hôtel Étoile</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(to right, #f0f4f8, #e6f0f5);
      color: #333;
      line-height: 1.6;
    }

    /* Container */
    .container {
      max-width: 1200px;
      margin: 20px auto;
      padding: 0 20px;
    }

    h1 {
      text-align: center;
      color: #2c3e50;
      margin-bottom: 20px;
      font-weight: 600;
    }

    p {
      color: #444;
      font-size: 16px;
      margin-bottom: 20px;
      text-align: center;
    }

    /* Contact Section */
    .contact-section {
      margin: 40px 0;
      display: flex;
      justify-content: center;
    }

    .contact-card {
      background-color: #ffffff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
      max-width: 600px;
      width: 100%;
      transition: transform 0.3s ease;
    }

    .contact-card:hover {
      transform: translateY(-5px);
    }

    .contact-card form {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    .contact-card label {
      color: #2c3e50;
      font-size: 14px;
      font-weight: 500;
      margin-bottom: 5px;
    }

    .contact-card input,
    .contact-card textarea {
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 14px;
      font-family: 'Poppins', sans-serif;
      transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .contact-card input:focus,
    .contact-card textarea:focus {
      border-color: #007bff;
      box-shadow: 0 0 5px rgba(0, 123, 255, 0.3);
      outline: none;
    }

    .contact-card textarea {
      resize: vertical;
      min-height: 120px;
    }

    .contact-card button {
      padding: 12px;
      background-color: #007bff;
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 14px;
      font-weight: 500;
      cursor: pointer;
      transition: background-color 0.3s ease, transform 0.3s ease;
    }

    .contact-card button:hover {
      background-color: #0056b3;
      transform: scale(1.02);
    }

    /* Success Message */
    .success-message {
      text-align: center;
      padding: 12px;
      margin-bottom: 20px;
      border-radius: 8px;
      font-size: 14px;
      background-color: #e8f5e9;
      color: #2e7d32;
      border: 1px solid #c8e6c9;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .contact-card {
        padding: 20px;
      }

      .container {
        padding: 0 15px;
      }
    }
     /* Header */
     header {
      background-color: #ffffff;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
      padding: 15px 0;
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    .header-container {
      max-width: 1200px;
      margin: 0 auto;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0 20px;
    }

    .header-left {
      display: flex;
      align-items: center;
    }

    .header-left img {
      width: 50px;
      height: auto;
      margin-right: 10px;
    }

    .header-left h1 {
      font-size: 24px;
      color: #2c3e50;
      font-weight: 600;
    }

    nav {
      margin-left: auto; /* Pousse la nav à droite */
    }

    nav ul {
      list-style: none;
      display: flex;
      gap: 20px;
      margin: 0;
      padding: 0;
    }

    nav ul li a {
      color: #007bff;
      text-decoration: none;
      font-size: 16px;
      font-weight: 500;
      transition: color 0.3s ease;
    }

    nav ul li a:hover {
      color: #0056b3;
      text-decoration: underline;
    }
     /* Footer */
     footer {
      background-color: #2c3e50;
      color: #ffffff;
      padding: 40px 0;
    }

    .footer-container {
      max-width: 1200px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
      padding: 0 20px;
    }

    .footer-column h3 {
      font-size: 18px;
      margin-bottom: 15px;
      font-weight: 600;
    }

    .footer-column p,
    .footer-column a {
      color: #d1d8e0;
      font-size: 14px;
      margin: 5px 0;
      text-decoration: none;
    }

    .footer-column a:hover {
      color: #007bff;
    }

    .social-links {
      display: flex;
      gap: 15px;
    }

    .social-links img {
      width: 30px;
      height: 30px;
      transition: transform 0.3s ease;
    }

    .social-links img:hover {
      transform: scale(1.1);
    }

    .footer-bottom {
      text-align: center;
      margin-top: 20px;
      padding-top: 20px;
      border-top: 1px solid #4a6278;
      font-size: 14px;
      color: #d1d8e0;
    }

    @media (max-width: 768px) {
      .header-container {
        flex-direction: column;
        gap: 10px;
      }
      nav {
        margin-left: 0;
        align-self: center;
      }
      nav ul {
        flex-direction: column;
        align-items: center;
        gap: 10px;
      }
      .chambres-grid,
      .services-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
  <?php include 'header.php'; ?>

  <div class="container">
    <!-- Contact Section -->
    <section class="contact-section">
      <div class="contact-card">
        <h1>Contactez-nous</h1>
        <p>
          Nous sommes à votre disposition pour toute question ou demande. Remplissez le formulaire
          ci-dessous, et notre équipe vous répondra dans les plus brefs délais.
        </p>
        <?php
        // Afficher un message de succès si défini
        if (isset($_SESSION['contact_success'])) {
          echo '<div class="success-message">' . htmlspecialchars($_SESSION['contact_success']) . '</div>';
          unset($_SESSION['contact_success']);
        }
        ?>
        <form action="../ControlleurHotel/controlleurContact.php" method="post" aria-label="Formulaire de contact">
          <label for="nom">Nom</label>
          <input type="text" id="nom" name="nom" required aria-required="true">
          
          <label for="email">Email</label>
          <input type="email" id="email" name="email" required aria-required="true">
          
          <label for="message">Message</label>
          <textarea id="message" name="message" required aria-required="true"></textarea>
          
          <button type="submit">Envoyer</button>
        </form>
      </div>
    </section>
  </div>

  <?php include 'footer.php'; ?>
</body>
</html>
?>
</xArtifact>