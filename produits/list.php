<?php
session_start();
require '../CNX/db.php';

$selectedCat = $_GET['cat'] ?? '';
$selectedBrand = $_GET['brand'] ?? '';
$sortBy = $_GET['sort'] ?? 'default';
$page = max(1, intval($_GET['page'] ?? 1));
$perPage = 12;
$offset = ($page - 1) * $perPage;

$sql = "SELECT p.*, c.nom AS categorie FROM products p LEFT JOIN categories c ON p.categorie_id = c.id WHERE 1=1";
$countSql = "SELECT COUNT(*) FROM products p LEFT JOIN categories c ON p.categorie_id = c.id WHERE 1=1";
$params = [];
$countParams = [];

if(!empty($selectedCat)){
    $sql .= " AND c.nom = ?";
    $countSql .= " AND c.nom = ?";
    $params[] = $selectedCat;
    $countParams[] = $selectedCat;
}
if(!empty($selectedBrand)){
    $sql .= " AND p.marque = ?";
    $countSql .= " AND p.marque = ?";
    $params[] = $selectedBrand;
    $countParams[] = $selectedBrand;
}

switch($sortBy) {
    case 'price_asc': $sql .= " ORDER BY p.prix ASC"; break;
    case 'price_desc': $sql .= " ORDER BY p.prix DESC"; break;
    case 'name': $sql .= " ORDER BY p.nom ASC"; break;
    case 'newest': $sql .= " ORDER BY p.id DESC"; break;
    default: $sql .= " ORDER BY p.marque ASC, p.nom ASC";
}

$countReq = $pdo->prepare($countSql);
$countReq->execute($countParams);
$totalProducts = $countReq->fetchColumn();
$totalPages = max(1, ceil($totalProducts / $perPage));

$sql .= " LIMIT $perPage OFFSET $offset";
$requete = $pdo->prepare($sql);
$requete->execute($params);
$products = $requete->fetchAll(PDO::FETCH_ASSOC);

$catReq = $pdo->query("SELECT DISTINCT c.nom FROM categories c INNER JOIN products p ON p.categorie_id = c.id ORDER BY c.nom");
$categories = $catReq->fetchAll(PDO::FETCH_COLUMN);

$brandReq = $pdo->query("SELECT DISTINCT marque FROM products WHERE marque != '' ORDER BY marque ASC");
$brands = $brandReq->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nos Parfums - Elegance Casa</title>
    <meta name="description" content="Explorez notre catalogue de parfums de luxe. Filtrer par marque, catégorie et prix. Livraison rapide au Maroc.">
    <meta property="og:title" content="Nos Parfums - Elegance Casa">
    <meta property="og:type" content="website">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/navbar.css" rel="stylesheet">
    <link href="../assets/css/list.css" rel="stylesheet">
    <link href="../assets/css/motion-bg.css" rel="stylesheet">
</head>

<body>

<?php $base_path = '../'; $active_page = 'boutique'; include __DIR__ . '/../partials/navbar.php'; ?>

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
        <div class="hero-section">
            <h1>Nos Parfums</h1>
            <p>Explorez notre collection de fragrances d'exception, composées avec des ingrédients nobles</p>
            <div class="section-divider mt-4"></div>
        </div>
    </section>

    <div class="filters">
        <button class="filter-btn <?= empty($selectedCat) && empty($selectedBrand) ? 'active' : '' ?>" data-filter="all">
            <a href="list.php" style="color:inherit;text-decoration:none;">Tout (<?= $totalProducts ?>)</a>
        </button>
        <?php foreach($categories as $cat){ ?>
            <button class="filter-btn <?= $selectedCat === $cat ? 'active' : '' ?>" data-filter="<?= $cat ?>">
                <a href="?cat=<?= urlencode($cat) ?>" style="color:inherit;text-decoration:none;"><?= $cat ?></a>
            </button>
        <?php } ?>
    </div>

    <?php if(!empty($selectedBrand)){ ?>
        <div style="margin-bottom:15px;">
            <span style="background:#1a1a2e;color:#fff;padding:6px 14px;border-radius:20px;font-size:0.9rem;">
                Marque : <strong><?= htmlspecialchars($selectedBrand) ?></strong>
                <a href="?<?= !empty($selectedCat) ? 'cat='.urlencode($selectedCat) : '' ?>" style="color:#fff;margin-left:8px;text-decoration:none;">&times;</a>
            </span>
        </div>
    <?php } ?>

    <div class="brand-filter">
        <div class="custom-dropdown" id="brandDropdown">
            <div class="dropdown-trigger" onclick="toggleDropdown()">
                <i class="fas fa-wine-bottle dropdown-icon"></i>
                <span class="dropdown-label" id="brandLabel"><?= !empty($selectedBrand) ? htmlspecialchars($selectedBrand) : 'Toutes les marques' ?></span>
                <i class="fas fa-chevron-down dropdown-chevron"></i>
            </div>
            <div class="dropdown-menu-custom" id="brandMenu">
                <div class="dropdown-item <?= empty($selectedBrand) ? 'active' : '' ?>" data-value="" onclick="selectBrand(this)">
                    <span>Toutes les marques</span>
                    <?php if(empty($selectedBrand)){ ?><i class="fas fa-check"></i><?php } ?>
                </div>
                <?php foreach($brands as $brand){ ?>
                    <div class="dropdown-item <?= $selectedBrand === $brand ? 'active' : '' ?>" data-value="<?= $brand ?>" onclick="selectBrand(this)">
                        <span><?= $brand ?></span>
                        <?php if($selectedBrand === $brand){ ?><i class="fas fa-check"></i><?php } ?>
                    </div>
                <?php } ?>
            </div>
        </div>
        <input type="hidden" name="brand" id="brandInput" value="<?= $selectedBrand ?>">
    </div>

    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;flex-wrap:wrap;gap:10px;">
        <p style="color:var(--text-secondary);margin:0;"><?= $totalProducts ?> parfum(s) trouvé(s)</p>
        <div style="display:flex;gap:8px;align-items:center;">
            <span style="color:var(--text-secondary);font-size:0.85rem;">Trier par :</span>
            <a href="?<?= http_build_query(array_merge($_GET, ['sort' => 'default', 'page' => 1])) ?>" class="filter-btn <?= $sortBy === 'default' ? 'active' : '' ?>" style="padding:6px 12px;font-size:0.8rem;">Populaire</a>
            <a href="?<?= http_build_query(array_merge($_GET, ['sort' => 'price_asc', 'page' => 1])) ?>" class="filter-btn <?= $sortBy === 'price_asc' ? 'active' : '' ?>" style="padding:6px 12px;font-size:0.8rem;">Prix ↑</a>
            <a href="?<?= http_build_query(array_merge($_GET, ['sort' => 'price_desc', 'page' => 1])) ?>" class="filter-btn <?= $sortBy === 'price_desc' ? 'active' : '' ?>" style="padding:6px 12px;font-size:0.8rem;">Prix ↓</a>
            <a href="?<?= http_build_query(array_merge($_GET, ['sort' => 'name', 'page' => 1])) ?>" class="filter-btn <?= $sortBy === 'name' ? 'active' : '' ?>" style="padding:6px 12px;font-size:0.8rem;">A-Z</a>
            <a href="?<?= http_build_query(array_merge($_GET, ['sort' => 'newest', 'page' => 1])) ?>" class="filter-btn <?= $sortBy === 'newest' ? 'active' : '' ?>" style="padding:6px 12px;font-size:0.8rem;">Récent</a>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <?php foreach($products as $product){ ?>
            <div class="col-md-4 col-sm-6 course-item" data-category="<?= $product['categorie'] ?? '' ?>" data-brand="<?= $product['marque'] ?? '' ?>">
                <a href="details.php?id=<?= $product['id'] ?>" class="course-card-link">
                    <div class="course-card tilt-3d">
                        <div class="course-img-wrapper">
                            <?php if(!empty($product['image'])){ ?>
                                <img src="../assets/images/<?= $product['image'] ?>" alt="<?= htmlspecialchars($product['nom']) ?>" loading="lazy">
                            <?php }else{ ?>
                                <img src="../assets/images/no-image.png" alt="Pas d'image" loading="lazy">
                            <?php } ?>
                            <span class="course-badge"><?= htmlspecialchars($product['marque'] ?? '') ?></span>
                        </div>
                        <div class="course-body">
                            <h5 class="course-title"><?= htmlspecialchars($product['nom']) ?></h5>
                            <p class="course-desc"><?= htmlspecialchars(substr($product['description'], 0, 90)) ?>...</p>
                            <div class="course-footer">
                                <span class="course-price"><?= number_format($product['prix'], 2) ?> DH</span>
                                <?php if($product['stock'] <= 0){ ?>
                                    <span class="stock-badge out">Rupture de stock</span>
                                <?php }else{ ?>
                                    <span class="btn-details">Voir les détails</span>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        <?php } ?>
        <?php if(count($products) === 0){ ?>
            <div class="col-12 text-center py-5">
                <i class="fas fa-spray-can" style="font-size:3rem;color:#ccc;margin-bottom:15px;"></i>
                <h3 style="color:#999;">Aucun parfum trouvé</h3>
                <p style="color:#aaa;">Essayez une autre catégorie ou marque.</p>
                <a href="list.php" class="btn btn-primary" style="margin-top:10px;">Voir tous les parfums</a>
            </div>
        <?php } ?>
    </div>

    <?php if($totalPages > 1){ ?>
    <nav style="display:flex;justify-content:center;gap:6px;margin:30px 0 50px;flex-wrap:wrap;">
        <?php if($page > 1){ ?>
            <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>" class="filter-btn" style="padding:8px 14px;">←</a>
        <?php } ?>
        <?php for($i = 1; $i <= $totalPages; $i++){ ?>
            <a href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>" class="filter-btn <?= $i === $page ? 'active' : '' ?>" style="padding:8px 14px;"><?= $i ?></a>
        <?php } ?>
        <?php if($page < $totalPages){ ?>
            <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>" class="filter-btn" style="padding:8px 14px;">→</a>
        <?php } ?>
    </nav>
    <?php } ?>

</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>

<script src="../assets/js/main.js"></script>
<script src="../assets/js/motion-bg.js"></script>
<script src="../assets/js/list.js"></script>
<script>
function toggleDropdown() {
    const menu = document.getElementById('brandMenu');
    const trigger = document.querySelector('.dropdown-trigger');
    menu.classList.toggle('open');
    trigger.classList.toggle('open');
}

function selectBrand(item) {
    const value = item.getAttribute('data-value');
    const cat = '<?= $selectedCat ?>';
    if (value) {
        window.location.href = '?brand=' + encodeURIComponent(value) + (cat ? '&cat=' + encodeURIComponent(cat) : '');
    } else {
        window.location.href = 'list.php' + (cat ? '?cat=' + encodeURIComponent(cat) : '');
    }
}

document.addEventListener('click', function(e) {
    const dropdown = document.getElementById('brandDropdown');
    if (!dropdown.contains(e.target)) {
        document.getElementById('brandMenu').classList.remove('open');
        document.querySelector('.dropdown-trigger').classList.remove('open');
    }
});
</script>

</body>

</html>
