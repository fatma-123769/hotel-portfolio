<?php
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>À propos - Hôtel Étoile</title>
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

    /* About Section */
    .about-section {
      margin: 40px 0;
      text-align: center;
    }

    .about-section h2 {
      color: #2c3e50;
      font-size: 28px;
      margin-bottom: 20px;
      font-weight: 600;
    }

    .about-section p {
      max-width: 800px;
      margin: 0 auto 20px;
      line-height: 1.8;
    }

    /* Reviews Section */
    .reviews-section {
      margin: 40px 0;
    }

    .reviews-section h2 {
      text-align: center;
      color: #2c3e50;
      margin-bottom: 30px;
      font-weight: 600;
    }

    .reviews-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 20px;
    }

    .review-card {
      background-color: #ffffff;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
      text-align: center;
      transition: transform 0.3s ease;
    }

    .review-card:hover {
      transform: translateY(-5px);
    }

    .review-card img {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      margin-bottom: 15px;
      object-fit: cover;
    }

    .review-card h3 {
      color: #2c3e50;
      font-size: 18px;
      margin-bottom: 10px;
      font-weight: 500;
    }

    .review-card .stars {
      color: #f1c40f; /* Jaune pour les étoiles */
      font-size: 16px;
      margin-bottom: 10px;
    }

    .review-card .stars .empty {
      color: #ccc; /* Étoiles vides */
    }

    .review-card p {
      color: #444;
      font-size: 14px;
      line-height: 1.6;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .reviews-grid {
        grid-template-columns: 1fr;
      }

      .about-section p {
        padding: 0 20px;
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
    <!-- About Section -->
    <section class="about-section">
      <h1>À propos de l'Hôtel Étoile</h1>
      <p>Bienvenue à l'Hôtel Étoile, votre oasis de confort et d'élégance à Sfax, Tunisie.</p>
      <h2>Notre histoire</h2>
      <p>
        Fondé en 2010, l'Hôtel Étoile est un établissement familial dédié à offrir une expérience
        inoubliable à ses clients. Situé au cœur de Sfax, notre hôtel combine modernité et charme
        traditionnel pour créer un séjour unique. Que vous soyez en voyage d'affaires ou en vacances,
        notre équipe dévouée est là pour répondre à tous vos besoins.
      </p>
      <p>
        Nous proposons des chambres confortables, un restaurant gastronomique, une piscine extérieure,
        et bien plus encore. Notre mission est de faire de chaque visite un moment mémorable.
      </p>
    </section>

    <!-- Reviews Section -->
    <section class="reviews-section">
      <h2>Avis de nos clients</h2>
      <div class="reviews-grid">
        <!-- Avis 1 -->
        <div class="review-card">
          <img src="../assests/avatar1.jpg" alt="Client 1" />
          <h3>Sarah Ben Ammar</h3>
          <div class="stars">★★★★★</div>
          <p>
            Un séjour exceptionnel ! Le personnel est incroyablement accueillant, les chambres sont
            propres et modernes, et la piscine est un vrai plus. Je recommande vivement !
          </p>
        </div>
        <!-- Avis 2 -->
        <div class="review-card">
          <img src="../assests/avatar2.jpg" alt="Client 2" />
          <h3>Ahmed Trabelsi</h3>
          <div class="stars">★★★★☆</div>
          <p>
            Très bon hôtel avec un excellent service. Le restaurant propose des plats délicieux.
            Seul bémol, le Wi-Fi était un peu lent dans ma chambre.
          </p>
        </div>
        <!-- Avis 3 -->
        <div class="review-card">
          <img src="../assests/avatar3.jpg" alt="Client 3" />
          <h3>Leila Chaabane</h3>
          <div class="stars">★★★★★</div>
          <p>
            Tout était parfait, du check-in au check-out. L'ambiance est chaleureuse, et le personnel
            fait tout pour rendre votre séjour agréable. J'y retournerai sans hésiter !
          </p>
        </div>
      </div>
    </section>
  </div>

  <?php include '../Vue/footer.php'; ?>
</body>
</html>