
<?php
// Inclusion de la classe Chambre
require_once '../Modele/Chambre.php';


// Lecture des filtres depuis l'URL
$prixMin = isset($_GET['prix_min']) && is_numeric($_GET['prix_min']) ? (float)$_GET['prix_min'] : null;
$prixMax = isset($_GET['prix_max']) && is_numeric($_GET['prix_max']) ? (float)$_GET['prix_max'] : null;
$type = isset($_GET['type']) ? trim($_GET['type']) : null;

// Récupération des chambres filtrées
$chambres = Chambre::getAvailableChambres($prixMin, $prixMax, $type);

//Sécurisation : Vérifie l'existence et le type des paramètres GET.Conversion : Transforme les prix en float si valides, sinon null.Nettoyage : trim() supprime les espaces inutiles du type.
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Accueil - Hôtel Étoile</title>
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

    /* Container */
    .container {
      max-width: 1200px;
      margin: 20px auto;
      padding: 0 20px;
    }

    h1 {
      text-align: center;
      color: #2c3e50;
      margin-bottom: 40px;
      font-weight: 600;
    }

    /* Services */
    .services {
      margin: 40px 0;
    }

    .services h2 {
      text-align: center;
      color: #2c3e50;
      margin-bottom: 30px;
      font-weight: 600;
    }

    .services-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
      gap: 20px;
    }

    .service-card {
      background-color: #ffffff;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
      text-align: center;
      transition: transform 0.3s ease;
    }

    .service-card:hover {
      transform: translateY(-5px);
    }

    .service-card img {
      width: 50px;
      height: 50px;
      margin-bottom: 10px;
    }

    .service-card h3 {
      color: #2c3e50;
      font-size: 18px;
      margin-bottom: 10px;
    }

    .service-card p {
      color: #444;
      font-size: 14px;
    }

    /* Chambres */
    .chambres-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
      gap: 20px;
    }

    .chambre-card {
      background-color: #ffffff;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease;
    }

    .chambre-card:hover {
      transform: translateY(-5px);
    }

    .chambre-image {
      width: 100%;
      height: 200px;
      overflow: hidden;
      border-radius: 8px;
      margin-bottom: 15px;
    }

    .chambre-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.3s ease;
    }

    .chambre-card:hover .chambre-image img {
      transform: scale(1.05);
    }

    .chambre-card h3 {
      color: #2c3e50;
      margin: 0 0 10px;
      font-size: 20px;
      font-weight: 600;
    }

    .chambre-card p {
      margin: 5px 0;
      font-size: 14px;
      color: #444;
    }

    .chambre-card .prix {
      color: #007bff;
      font-weight: 500;
      font-size: 16px;
    }

    .chambre-card .disponible {
      color: #2e7d32;
      font-weight: 500;
    }

    .reserve-btn {
      display: inline-block;
      width: 100%;
      padding: 12px;
      background-color: #007bff;
      color: white;
      text-align: center;
      text-decoration: none;
      border-radius: 8px;
      font-size: 14px;
      font-weight: 500;
      transition: background-color 0.3s ease, transform 0.3s ease;
      margin-top: 10px;
    }

    .reserve-btn:hover {
      background-color: #0056b3;
      transform: scale(1.02);
    }

    .error-message {
      text-align: center;
      padding: 12px;
      margin-bottom: 20px;
      border-radius: 8px;
      font-size: 14px;
      background-color: #fbeaea;
      color: #d32f2f;
      border: 1px solid #f5c6cb;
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
     /* Carousel */
     .carousel {
  position: relative;
  overflow: hidden;
  width: 100%;
  max-width: 800px;
  margin: 30px auto;
}

.carousel-container {
  display: flex;
  transition: transform 0.5s ease-in-out;
}

.carousel-image {
  width: 100%;
  flex-shrink: 0;
}

.carousel-button {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  font-size: 2rem;
  background-color: rgba(0, 0, 0, 0.5);
  color: white;
  border: none;
  padding: 10px;
  cursor: pointer;
  z-index: 10;
}

.carousel-button.prev {
  left: 10px;
}

.carousel-button.next {
  right: 10px;
}
/*Hero*/
/* Hero Section */
.hero {
    position: relative;
    width: 100%;
    height: 500px;
    overflow: hidden;
    margin-bottom: 40px;
  }

  .hero-slider {
    display: flex;
    width: 100%;
    height: 100%;
  }

  .hero-slide {
    flex: 0 0 100%;
    height: 100%;
    background-size: cover;
    background-position: center;
    display: none;
  }

  .hero-slide.active {
    display: block;
  }

  .hero-content {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    text-align: center;
    color: white;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
    opacity: 0;
    animation: fadeInUp 1s ease-out forwards;
  }

  .hero-content h4 {
    font-size: 24px;
    font-weight: 400;
    margin-bottom: 10px;
  }

  .hero-content h1 {
    font-size: 48px;
    font-weight: 600;
    margin-bottom: 20px;
  }

  .hero-btn {
    display: inline-block;
    padding: 12px 24px;
    background-color: #007bff;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 500;
    transition: background-color 0.3s ease, transform 0.3s ease;
  }

  .hero-btn:hover {
    background-color: #0056b3;
    transform: scale(1.02);
  }

  .hero-arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background-color: rgba(0, 123, 255, 0.8);
    color: white;
    border: none;
    padding: 15px;
    font-size: 24px;
    cursor: pointer;
    border-radius: 50%;
    transition: background-color 0.3s ease;
  }

  .hero-arrow:hover {
    background-color: #0056b3;
  }

  .hero-arrow.left {
    left: 20px;
  }

  .hero-arrow.right {
    right: 20px;
  }

  /* Animation for hero-content */
  @keyframes fadeInUp {
    0% {
      opacity: 0;
      transform: translate(-50%, -30%);
    }
    100% {
      opacity: 1;
      transform: translate(-50%, -50%);
    }
  }

  /* Responsive */
  @media (max-width: 768px) {
    .hero {
      height: 300px;
    }

    .hero-content h4 {
      font-size: 18px;
    }

    .hero-content h1 {
      font-size: 32px;
    }

    .hero-btn {
      padding: 10px 20px;
      font-size: 14px;
    }

    .hero-arrow {
      padding: 10px;
      font-size: 18px;
    }
  }
  /* Home Offer Section */
  .home-offer {
    background: linear-gradient(to right, #ffffff, #f8fafc);
    padding: 40px 20px;
    margin: 40px 0;
    border-radius: 12px;
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    text-align: center;
  }

  .home-offer .content {
    max-width: 600px;
    margin: 0 auto;
  }

  .home-offer h3 {
    font-family: 'Poppins', sans-serif;
    font-size: 32px;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 15px;
  }

  .home-offer p {
    font-family: 'Poppins', sans-serif;
    font-size: 18px;
    color: #444;
    margin-bottom: 20px;
  }

  .offer-btn {
    display: inline-block;
    padding: 12px 24px;
    background-color: #007bff;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-family: 'Poppins', sans-serif;
    font-size: 16px;
    font-weight: 500;
    transition: background-color 0.3s ease, transform 0.3s ease;
  }

  .offer-btn:hover {
    background-color: #0056b3;
    transform: scale(1.02);
  }

  /* Responsive */
  @media (max-width: 768px) {
    .home-offer {
      padding: 20px 15px;
    }

    .home-offer h3 {
      font-size: 24px;
    }

    .home-offer p {
      font-size: 16px;
    }

    .offer-btn {
      padding: 10px 20px;
      font-size: 14px;
    }
  }
  </style>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css" />
</head>
<body>
  <?php include '../Vue/header.php'; ?>
  
<!-- Hero Section -->
<section class="hero">
  <div class="hero-slider">
    <!-- Slide 1 -->
    <div class="hero-slide active" style="background-image: url('../assests/carousel_1.jpg');">
      <div class="hero-content">
        <h4>Explore, Discover, Travel</h4>
        <h1>TRAVEL AROUND THE WORLD</h1>
        <a href="#chambres" class="hero-btn">Discover More</a>
      </div>
    </div>

    <!-- Slide 2 -->
    <div class="hero-slide" style="background-image: url('../assests/carousel_2.jpg');">
      <div class="hero-content">
        <h4>Live the Adventure</h4>
        <h1>EXPLORE NEW DESTINATIONS</h1>
        <a href="#chambres" class="hero-btn">Start Now</a>
      </div>
    </div>

    <!-- Slide 3 -->
    <div class="hero-slide" style="background-image: url('../assests/carousel_3.jpg');">
      <div class="hero-content">
        <h4>Relax & Enjoy</h4>
        <h1>LUXURY HOTELS WORLDWIDE</h1>
        <a href="#chambres" class="hero-btn">Book Today</a>
      </div>
    </div>
  </div>

  <!-- Navigation Arrows -->
  <button class="hero-arrow left" onclick="changeSlide(-1)">&#10094;</button>
  <button class="hero-arrow right" onclick="changeSlide(1)">&#10095;</button>
</section>


  <!-- Main Content -->
  <div class="container">
     
     <h1 class="main-title">Chambres Disponibles</h1>
     <form method="GET" class="bg-light p-3 rounded mb-4 shadow-sm">
  <div class="row g-3 align-items-end">
    <div class="col-md-3">
      <label for="prix_min" class="form-label">Prix Min</label>
      <input type="number" class="form-control" name="prix_min" id="prix_min" value="<?= htmlspecialchars($_GET['prix_min'] ?? '') ?>">
    </div>
    <div class="col-md-3">
      <label for="prix_max" class="form-label">Prix Max</label>
      <input type="number" class="form-control" name="prix_max" id="prix_max" value="<?= htmlspecialchars($_GET['prix_max'] ?? '') ?>">
    </div>
    <div class="col-md-3">
      <label for="type" class="form-label">Type de chambre</label>
      <select name="type" id="type" class="form-select">
        <option value="">-- Tous les types --</option>
        <option value="simple" <?= (($_GET['type'] ?? '') === 'simple') ? 'selected' : '' ?>>Simple</option>
        <option value="double" <?= (($_GET['type'] ?? '') === 'double') ? 'selected' : '' ?>>Double</option>
        <option value="suite" <?= (($_GET['type'] ?? '') === 'suite') ? 'selected' : '' ?>>Suite</option>
      </select>
    </div>
    <div class="col-md-3">
      <button type="submit" class="btn btn-primary w-100">Filtrer</button>
    </div>
  </div>
</form>

    <!-- Chambres -->
    <?php if (empty($chambres)): ?>
      <div class="error-message">Aucune chambre disponible pour le moment.</div>
    <?php else: ?>
      <div class="chambres-grid">
        <?php foreach ($chambres as $chambre): ?>
          <div class="chambre-card">
            <!-- Affichage de l'image -->
            <div class="chambre-image">
              <?php
              $numero = htmlspecialchars($chambre->numero_chambre);
              $imageWebPath = "../assests/chambre_{$numero}.jpg";
              $imageFsPath = $_SERVER['DOCUMENT_ROOT'] . "/hotel-management/assests/chambre_{$numero}.jpg";//Racine du serveur web où sont stockés les fichiers du site Cette ligne construit le chemin absolu sur le serveur vers l'image de la chambre

              
              ?>
              <img src="<?php echo htmlspecialchars($imageWebPath); ?>" alt="Chambre <?php echo $numero; ?>" />
            </div>

            <h3>Chambre <?php echo $numero; ?> (<?php echo htmlspecialchars($chambre->type); ?>)</h3>
            <p class="prix"><?php echo number_format($chambre->prix_par_nuit, 2, ',', ' ') . ' € / nuit'; ?></p>
            <p class="disponible"><?php echo Chambre::$statusLabels[$chambre->disponibilite]; ?></p>

            <?php if (!empty($chambre->description)): ?>
              <p><?php echo htmlspecialchars($chambre->description); ?></p>
            <?php endif; ?>

            <a href="reservation.php?numero_chambre=<?php echo urlencode($numero); ?>" class="reserve-btn">Réserver</a>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <!-- Services -->
    <section class="services">
      <h2>Nos Services</h2>
      <div class="services-grid">
        <div class="service-card">
          <img src="../assests/wifi.png" alt="Icône Wi-Fi" />
          <h3>Wi-Fi Gratuit</h3>
          <p>Restez connecté avec notre Wi-Fi haut débit disponible dans tout l'hôtel.</p>
        </div>
        <div class="service-card">
          <img src="../assests/picine.png" alt="Icône Piscine" />
          <h3>Piscine</h3>
          <p>Profitez de notre piscine extérieure chauffée toute l'année.</p>
        </div>
        <div class="service-card">
          <img src="../assests/restaurant.png" alt="Icône Restaurant" />
          <h3>Restaurant</h3>
          <p>Dégustez des plats délicieux dans notre restaurant gastronomique.</p>
        </div>
        <div class="service-card">
          <img src="../assests/parking.png" alt="Icône Parking" />
          <h3>Parking Gratuit</h3>
          <p>Stationnez facilement avec notre parking sécurisé gratuit.</p>
        </div>
      </div>
    </section>
    <section class ="home-offer">
        <div class ="content">
            <h3>up to 50%</h3>
            <p>profiter de notre promotion</p>
            <a  class ="hero-btn" href="../Vue/reservation.php">reserver</a>
        </div>
    </section>
  </div>

  <?php include '../Vue/footer.php'; ?>
  <script>
  let currentSlide = 0;
  const slides = document.querySelectorAll('.hero-slide');
  const totalSlides = slides.length;

  function changeSlide(direction) {
    // Retirer la classe active
    slides[currentSlide].classList.remove('active');
    // Réinitialiser l'animation
    const currentContent = slides[currentSlide].querySelector('.hero-content');
    currentContent.style.animation = 'none';
    currentContent.offsetHeight; // Forcer le reflow
    currentContent.style.animation = null;

    // Mettre à jour l'index
    currentSlide = (currentSlide + direction + totalSlides) % totalSlides;

    // Ajouter la classe active
    slides[currentSlide].classList.add('active');
  }

  // Initialiser le premier slide
  slides[currentSlide].classList.add('active');
  //Les flèches appellent changeSlide(1) (suivant) ou changeSlide(-1) (précédent)Le système boucle en continu (slide 3 → slide 1)Les transitions sont gérées par CSS via la classe active
</script>
</body>
</html>
