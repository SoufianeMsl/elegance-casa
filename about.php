<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>À Propos - Elegance Casa</title>
    <meta name="description" content="Découvrez l'histoire d'Elegance Casa, maison de parfumerie de luxe artisanale au Maroc.">
    <meta property="og:title" content="À Propos - Elegance Casa">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/navbar.css" rel="stylesheet">
    <link href="assets/css/about.css" rel="stylesheet">
    <link href="assets/css/motion-bg.css" rel="stylesheet">
</head>

<body>

<?php $base_path = ''; $active_page = 'about'; include __DIR__ . '/partials/navbar.php'; ?>

<div class="container">

    <section class="hero" style="min-height:40vh;">
        <div class="hero-bg"></div>
        <div class="motion-blobs">
            <div class="motion-blob motion-blob--violet"></div>
            <div class="motion-blob motion-blob--indigo"></div>
            <div class="motion-blob motion-blob--gold"></div>
            <div class="motion-blob motion-blob--rose"></div>
        </div>
        <div class="motion-grid"></div>
        <canvas id="motion-particles"></canvas>
        <div class="motion-vignette"></div>
        <div class="about-hero">
            <h1>À Propos d'Elegance Casa</h1>
            <p>Une maison de parfumerie dédiée à l'art de la fragrance, où chaque création raconte une histoire unique d'élégance et de raffinement.</p>
            <div class="section-divider"></div>
        </div>
    </section>

    <div class="about-card">
        <h2><i class="fas fa-bullseye"></i> Notre Mission</h2>
        <p>Offrir des parfums artisanaux d'exception, conçus avec des ingrédients nobles et durables, à des prix accessibles. Chez Elegance Casa, nous croyons que chaque personne mérite de porter une fragrance qui sublime sa personnalité et éveille ses sens.</p>
    </div>

    <div class="about-card">
        <h2><i class="fas fa-star"></i> Pourquoi Choisir Elegance Casa ?</h2>
        <p>Nos parfums sont créés par des maîtres parfumeurs passionnés, utilisant des matières premières sélectionnées avec soin. Chaque flacon est une œuvre d'art, chaque pulvérisation une expérience sensorielle inoubliable.</p>
    </div>

    <div class="features-grid">
        <div class="feature-card tilt-3d">
            <div class="feature-icon purple"><i class="fas fa-spray-can"></i></div>
            <h3>Compositions Uniques</h3>
            <p>Chaque parfum est une composition exclusive, créée par nos maîtres parfumeurs</p>
        </div>
        <div class="feature-card tilt-3d">
            <div class="feature-icon green"><i class="fas fa-leaf"></i></div>
            <h3>Ingrédients Premium</h3>
            <p>Matières premières nobles sélectionnées dans le monde entier</p>
        </div>
        <div class="feature-card tilt-3d">
            <div class="feature-icon orange"><i class="fas fa-gift"></i></div>
            <h3>Écrins de Luxe</h3>
            <p>Emballages soignés et coffrets cadeaux pour des occasions spéciales</p>
        </div>
        <div class="feature-card tilt-3d">
            <div class="feature-icon pink"><i class="fas fa-headset"></i></div>
            <h3>Service Personnalisé</h3>
            <p>Conseils d'experts pour trouver la fragrance qui vous ressemble</p>
        </div>
    </div>

    <div class="categories-section">
        <h2>Nos Collections</h2>
        <div class="categories-grid">
            <a href="produits/list.php" class="cat-tag">
                <i class="fas fa-heart"></i>
                <span>Parfums Femme</span>
            </a>
            <a href="produits/list.php" class="cat-tag">
                <i class="fas fa-user-tie"></i>
                <span>Parfums Homme</span>
            </a>
            <a href="produits/list.php" class="cat-tag">
                <i class="fas fa-gift"></i>
                <span>Coffrets Cadeaux</span>
            </a>
            <a href="produits/list.php" class="cat-tag">
                <i class="fas fa-tint"></i>
                <span>Eaux de Toilette</span>
            </a>
            <a href="produits/list.php" class="cat-tag">
                <i class="fas fa-home"></i>
                <span>Parfums d'Intérieur</span>
            </a>
            <a href="produits/list.php" class="cat-tag">
                <i class="fas fa-spa"></i>
                <span>Soins du Corps</span>
            </a>
        </div>
    </div>

    <div class="cta-section">
        <h2>Prêt à Découvrir ?</h2>
        <p>Explorez notre collection exclusive et trouvez la fragrance qui vous accompagnera au quotidien.</p>
        <a href="produits/list.php" class="btn-cta">
            <i class="fas fa-spray-can"></i> Découvrir nos parfums
        </a>
    </div>

</div>

<?php include __DIR__ . '/partials/footer.php'; ?>

<script src="assets/js/main.js"></script>
<script src="assets/js/motion-bg.js"></script>

</body>
</html>
