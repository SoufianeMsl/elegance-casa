<?php
session_start();
require 'CNX/db.php';

$topProducts = $pdo->query("
    SELECT p.*, c.nom AS categorie
    FROM products p
    LEFT JOIN categories c ON p.categorie_id = c.id
    ORDER BY RAND()
    LIMIT 6
")->fetchAll(PDO::FETCH_ASSOC);

$stats = [
    'produits' => $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn(),
    'categories' => $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn(),
    'clients' => $pdo->query("SELECT COUNT(*) FROM users WHERE role='client'")->fetchColumn(),
];
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elegance Casa - Parfumerie de Luxe</title>
    <meta name="description" content="Elegance Casa - Découvrez notre collection exclusive de parfums de luxe artisanaux. Parfums homme et femme, coffrets cadeaux, soins du corps. Livraison au Maroc.">
    <meta property="og:title" content="Elegance Casa - Parfumerie de Luxe">
    <meta property="og:description" content="Collection exclusive de parfums de luxe artisanaux au Maroc.">
    <meta property="og:type" content="website">
    <meta property="og:image" content="assets/images/logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/navbar.css" rel="stylesheet">
    <link href="assets/css/home.css" rel="stylesheet">
    <link href="assets/css/motion-bg.css" rel="stylesheet">
</head>

<body>

<?php $base_path = ''; $active_page = 'home'; include __DIR__ . '/partials/navbar.php'; ?>

<section class="hero">
    <div class="hero-bg"></div>

    <!-- Motion Background -->
    <div class="motion-blobs">
        <div class="motion-blob motion-blob--violet"></div>
        <div class="motion-blob motion-blob--indigo"></div>
        <div class="motion-blob motion-blob--gold"></div>
        <div class="motion-blob motion-blob--rose"></div>
    </div>
    <div class="motion-grid"></div>
    <canvas id="motion-particles"></canvas>
    <div class="motion-vignette"></div>

    <div class="container">
        <div class="hero-content">
            <span class="hero-badge"><i class="fas fa-gem"></i> Collection Exclusive 2026</span>
            <h1>L'Art de la Parfumerie. <span class="gradient-text">Réinventé.</span></h1>
            <p>Découvrez notre collection exclusive de parfums de luxe, soins du corps et coffrets cadeaux. L'élégance à chaque instant, signée Elegance Casa.</p>
            <div class="hero-actions">
                <a href="produits/list.php" class="btn-primary-lg">
                    <i class="fas fa-spray-can"></i> Découvrir nos parfums
                </a>
                <a href="about.php" class="btn-outline-lg">
                    <i class="fas fa-play-circle"></i> Notre histoire
                </a>
            </div>
            <div class="hero-stats">
                <div class="hero-stat">
                    <span class="hero-stat-num"><?= $stats['produits'] ?>+</span>
                    <span class="hero-stat-label">Parfums</span>
                </div>
                <div class="hero-stat-divider"></div>
                <div class="hero-stat">
                    <span class="hero-stat-num"><?= $stats['categories'] ?></span>
                    <span class="hero-stat-label">Collections</span>
                </div>
                <div class="hero-stat-divider"></div>
                <div class="hero-stat">
                    <span class="hero-stat-num">100%</span>
                    <span class="hero-stat-label">Artisanal</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="features">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Pourquoi nous choisir</span>
            <h2>Une expérience de parfumerie <span class="gradient-text">unique</span></h2>
        </div>
        <div class="features-grid">
            <div class="feature-card tilt-3d">
                <div class="feature-icon blue"><i class="fas fa-spray-can"></i></div>
                <h3>Fabrication Artisanale</h3>
                <p>Chaque parfum est composé avec des ingrédients nobles et soigneusement sélectionnés par nos maîtres parfumeurs</p>
            </div>
            <div class="feature-card tilt-3d">
                <div class="feature-icon purple"><i class="fas fa-gift"></i></div>
                <h3>Coffrets Cadeaux</h3>
                <p>Nos coffrets exclusifs dans des écrins de luxe, parfaits pour offrir un moment de bonheur</p>
            </div>
            <div class="feature-card tilt-3d">
                <div class="feature-icon green"><i class="fas fa-leaf"></i></div>
                <h3>Ingrédients Naturels</h3>
                <p>Nous privilégions les matières premières naturelles et durables pour des parfums authentiques</p>
            </div>
            <div class="feature-card tilt-3d">
                <div class="feature-icon orange"><i class="fas fa-truck"></i></div>
                <h3>Livraison Premium</h3>
                <p>Livraison offerte et emballage cadeau soigné pour une expérience d'achat inoubliable</p>
            </div>
            <div class="feature-card tilt-3d">
                <div class="feature-icon pink"><i class="fas fa-heart"></i></div>
                <h3>Soins du Corps</h3>
                <p>Complétez votre rituel de beauté avec nos laits corporels et huiles sèches parfumées</p>
            </div>
            <div class="feature-card tilt-3d">
                <div class="feature-icon red"><i class="fas fa-headset"></i></div>
                <h3>Conseil Personnalisé</h3>
                <p>Notre équipe est disponible pour vous guider dans le choix du parfum qui vous ressemble</p>
            </div>
        </div>
    </div>
</section>

<section class="courses">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Nos créations</span>
            <h2>Parfums <span class="gradient-text">populaires</span></h2>
            <p>Découvrez nos fragrances les plus appréciées, capables de sublimer votre personnalité</p>
        </div>
        <div class="courses-grid">
            <?php foreach($topProducts as $product){ ?>
                <a href="produits/details.php?id=<?= $product['id'] ?>" class="course-card tilt-3d">
                    <div class="course-img">
                        <img src="assets/images/<?= $product['image'] ?>" alt="<?= htmlspecialchars($product['nom']) ?>" loading="lazy">
                        <span class="course-cat"><?= htmlspecialchars($product['marque'] ?? $product['categorie'] ?? '') ?></span>
                    </div>
                    <div class="course-body">
                        <h3><?= htmlspecialchars($product['nom']) ?></h3>
                        <div class="course-footer">
                            <span class="course-price"><?= number_format($product['prix'], 2) ?> DH</span>
                            <span class="course-btn"><i class="fas fa-arrow-right"></i></span>
                        </div>
                    </div>
                </a>
            <?php } ?>
        </div>
        <div class="courses-cta">
            <a href="produits/list.php" class="btn-primary-lg">
                <i class="fas fa-th-large"></i> Voir toute la collection
            </a>
        </div>
    </div>
</section>

<section class="features">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Nos marques</span>
            <h2>Maisons <span class="gradient-text">de prestige</span></h2>
            <p>Nous sélectionnons les plus grandes maisons de parfumerie pour vous offrir le meilleur</p>
        </div>
        <div style="display:flex;flex-wrap:wrap;justify-content:center;gap:20px;margin-top:30px;">
            <?php
            $topBrands = $pdo->query("SELECT marque, COUNT(*) as cnt FROM products WHERE marque != '' GROUP BY marque ORDER BY cnt DESC LIMIT 12")->fetchAll(PDO::FETCH_ASSOC);
            foreach($topBrands as $tb){ ?>
                <a href="produits/list.php?brand=<?= urlencode($tb['marque']) ?>" style="display:inline-flex;align-items:center;gap:8px;padding:12px 24px;background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);border-radius:30px;text-decoration:none;color:inherit;font-weight:500;transition:all 0.3s;">
                    <i class="fas fa-certificate" style="color:#c9a84c;"></i>
                    <?= htmlspecialchars($tb['marque']) ?>
                    <span style="background:rgba(201,168,76,0.2);color:#c9a84c;padding:2px 8px;border-radius:10px;font-size:0.75rem;"><?= $tb['cnt'] ?></span>
                </a>
            <?php } ?>
        </div>
    </div>
</section>

<section class="cta-banner">
    <div class="container">
        <div class="cta-content">
            <h2>Prêt à trouver votre signature olfactive ?</h2>
            <p>Rejoignez des centaines de clients qui ont découvert leur parfum d'exception chez Elegance Casa.</p>
            <a href="produits/list.php" class="btn-white-lg">
                <i class="fas fa-gem"></i> Explorer la collection
            </a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>

<script src="assets/js/main.js"></script>
<script src="assets/js/motion-bg.js"></script>

</body>
</html>
