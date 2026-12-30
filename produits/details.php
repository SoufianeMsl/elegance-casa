<?php
session_start();
require '../CNX/db.php';

$id = $_GET['id'] ?? 0;
$requete = $pdo->prepare("
    SELECT p.*, c.nom AS categorie
    FROM products p
    LEFT JOIN categories c
    ON p.categorie_id = c.id
    WHERE p.id = ?
");
$requete->execute([$id]);
$product = $requete->fetch(PDO::FETCH_ASSOC);
if(!$product){
    header("Location: list.php");
    exit();
}

$isWishlisted = false;
if(isset($_SESSION['user_id'])){
    $check = $pdo->prepare("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?");
    $check->execute([$_SESSION['user_id'], $product['id']]);
    $isWishlisted = (bool)$check->fetch();
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($product['nom']) ?> - Elegance Casa</title>
    <meta name="description" content="<?= htmlspecialchars(substr($product['description'], 0, 160)) ?>">
    <meta property="og:title" content="<?= htmlspecialchars($product['nom']) ?> - Elegance Casa">
    <meta property="og:type" content="product">
    <meta property="og:image" content="assets/images/<?= htmlspecialchars($product['image']) ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/navbar.css" rel="stylesheet">
    <link href="../assets/css/details.css" rel="stylesheet">
    <link href="../assets/css/motion-bg.css" rel="stylesheet">
</head>

<body>

<?php $base_path = '../'; $active_page = 'boutique'; include __DIR__ . '/../partials/navbar.php'; ?>

<section class="hero" style="min-height:40vh;padding:120px 0 60px;">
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
</section>

<div class="container">

    <div class="breadcrumb-area">
        <ol>
            <li><a href="list.php">Boutique</a></li>
            <li class="sep"><i class="fas fa-chevron-right"></i></li>
            <li><a href="list.php?brand=<?= urlencode($product['marque']) ?>"><?= htmlspecialchars($product['marque']) ?></a></li>
            <li class="sep"><i class="fas fa-chevron-right"></i></li>
            <li class="current"><?= htmlspecialchars($product['nom']) ?></li>
        </ol>
    </div>

    <div class="detail-main">

        <div class="detail-left">

            <div class="detail-img-card">
                <?php if(!empty($product['image'])){ ?>
                    <div class="detail-img-wrapper">
                        <img src="../assets/images/<?= $product['image'] ?>" alt="<?= htmlspecialchars($product['nom']) ?>" loading="lazy">
                    </div>
                <?php } ?>
            </div>

            <div class="detail-info">
                <div style="margin-bottom:8px;">
                    <a href="list.php?brand=<?= urlencode($product['marque']) ?>" class="detail-brand"><?= htmlspecialchars($product['marque']) ?></a>
                </div>
                <h1 class="detail-title"><?= htmlspecialchars($product['nom']) ?></h1>

                <div class="detail-category">
                    <span>Catégorie :</span>
                    <a href="list.php?cat=<?= urlencode($product['categorie'] ?? '') ?>"><?= htmlspecialchars($product['categorie'] ?? '') ?></a>
                </div>

                <p class="detail-desc"><?= htmlspecialchars($product['description']) ?></p>

                <div class="detail-price"><?= number_format($product['prix'], 2) ?> DH</div>

                <div class="detail-stock">
                    <span class="dot"></span>
                    <?php if($product['stock'] <= 0){ ?>
                        <span class="stock-out"><strong>Rupture de stock</strong></span>
                    <?php }else{ ?>
                        <span><strong>En stock :</strong> <?= $product['stock'] ?> disponibles</span>
                    <?php } ?>
                </div>

                <?php if($product['stock'] <= 0){ ?>
                    <button type="button" class="btn-add-cart" disabled style="opacity:0.5;cursor:not-allowed;">
                        <i class="fas fa-ban"></i> Rupture de stock
                    </button>
                <?php }else{ ?>
                <div class="qty-section">
                    <span class="qty-label">Quantité</span>
                    <form action="../cart/add_to_cart.php" method="POST">
                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        <div class="qty-selector">
                            <button type="button" onclick="changeQty(-1)"><i class="fas fa-minus"></i></button>
                            <input type="number" id="qty" name="quantity" value="1" min="1" max="<?= $product['stock'] ?>" readonly>
                            <button type="button" onclick="changeQty(1)"><i class="fas fa-plus"></i></button>
                        </div>
                        <button type="submit" class="btn-add-cart">
                            <i class="fas fa-shopping-cart"></i> Ajouter au panier
                        </button>
                    </form>
                </div>
                <?php } ?>

                <div class="detail-actions">
                    <a href="list.php" class="btn-back">
                        <i class="fas fa-arrow-left"></i> Retour à la boutique
                    </a>
                    <button type="button" class="btn-wishlist <?= $isWishlisted ? 'active' : '' ?>" onclick="toggleWishlist(<?= $product['id'] ?>)" id="wishlistBtn">
                        <i class="<?= $isWishlisted ? 'fas' : 'far' ?> fa-heart"></i>
                    </button>
                </div>
            </div>

        </div>

        <div class="detail-sidebar">

            <div class="sidebar-card">
                <div class="sidebar-card-title">Détails du parfum</div>
                <div class="stats-list">
                    <div class="stat-item">
                        <div class="stat-icon"><i class="fas fa-certificate"></i></div>
                        <div class="stat-content">
                            <span class="stat-label">Marque</span>
                            <span class="stat-value"><?= htmlspecialchars($product['marque']) ?></span>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon"><i class="fas fa-signal"></i></div>
                        <div class="stat-content">
                            <span class="stat-label">Concentration</span>
                            <span class="stat-value">Eau de Parfum</span>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon"><i class="fas fa-clock"></i></div>
                        <div class="stat-content">
                            <span class="stat-label">Longévité</span>
                            <span class="stat-value">8-12 heures</span>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon"><i class="fas fa-wind"></i></div>
                        <div class="stat-content">
                            <span class="stat-label">Sillage</span>
                            <span class="stat-value">Intense</span>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon"><i class="fas fa-globe"></i></div>
                        <div class="stat-content">
                            <span class="stat-label">Famille</span>
                            <span class="stat-value"><?= htmlspecialchars($product['categorie'] ?? '') ?></span>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon"><i class="fas fa-infinity"></i></div>
                        <div class="stat-content">
                            <span class="stat-label">Format</span>
                            <span class="stat-value">100ml</span>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon"><i class="fas fa-shield-alt"></i></div>
                        <div class="stat-content">
                            <span class="stat-label">Authenticité</span>
                            <span class="stat-value">100% Originel</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="guarantee-card">
                <div class="guarantee-icon"><i class="fas fa-shield-alt"></i></div>
                <div class="guarantee-content">
                    <h4>Garantie satisfait ou remboursé</h4>
                    <p>Vous avez 14 jours pour demander un remboursement si le parfum ne vous convient pas.</p>
                </div>
            </div>


        </div>

    </div>

    <div class="detail-tabs-section">
        <div class="tabs-header">
            <button class="tab-btn active" data-tab="description">
                <i class="fas fa-info-circle"></i> Description
            </button>
            <button class="tab-btn" data-tab="contenu">
                <i class="fas fa-list"></i> Notes du parfum
            </button>
        </div>

        <div class="tab-content active" id="description">
            <h3>Description</h3>
            <p><?= htmlspecialchars($product['description']) ?></p>
            <h4 class="detail-content-title">Ce que vous apprécierez :</h4>
            <ul>
                <li><i class="fas fa-check-circle"></i> Notes de tête vibrantes</li>
                <li><i class="fas fa-check-circle"></i> Cœur de fragrance envoûtant</li>
                <li><i class="fas fa-check-circle"></i> Fond boisé et sensuel</li>
                <li><i class="fas fa-check-circle"></i> Longévité exceptionnelle</li>
                <li><i class="fas fa-check-circle"></i> Flacon de luxe <?= htmlspecialchars($product['marque']) ?></li>
                <li><i class="fas fa-check-circle"></i> Emballage cadeau disponible</li>
            </ul>
        </div>

        <div class="tab-content" id="contenu">
            <h3>Pyramide Olfactive</h3>
            <p>Explorez les différentes notes qui composent cette fragrance unique.</p>
            <ul>
                <li><i class="fas fa-check-circle"></i> Notes de tête : bergamote, fruits, poivre rose</li>
                <li><i class="fas fa-check-circle"></i> Notes de cœur : fleurs, épices, aromates</li>
                <li><i class="fas fa-check-circle"></i> Notes de fond : bois, musc, ambre</li>
                <li><i class="fas fa-check-circle"></i> Famille olfactive : <?= htmlspecialchars($product['categorie'] ?? '') ?></li>
                <li><i class="fas fa-check-circle"></i> Longévité : 8-12 heures</li>
                <li><i class="fas fa-check-circle"></i> Sillage : Intense</li>
            </ul>
        </div>
    </div>

</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>

<script src="../assets/js/main.js"></script>
<script src="../assets/js/motion-bg.js"></script>
<script src="../assets/js/details.js"></script>
<script>
function toggleWishlist(productId) {
    fetch('toggle_wishlist.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'product_id=' + productId
    })
    .then(r => r.json())
    .then(data => {
        if (data.status === 'login_required') {
            window.location.href = '../auth/login.php';
            return;
        }
        const btn = document.getElementById('wishlistBtn');
        const icon = btn.querySelector('i');
        if (data.status === 'added') {
            btn.classList.add('active');
            icon.className = 'fas fa-heart';
        } else {
            btn.classList.remove('active');
            icon.className = 'far fa-heart';
        }
    });
}
</script>

</body>
</html>
