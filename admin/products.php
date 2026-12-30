<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){ header("Location: ../auth/login.php"); exit(); }
require '../CNX/db.php';
$keyword = $_GET['keyword'] ?? "";
$selectedBrand = $_GET['brand'] ?? "";
if (!empty($keyword)) {
    $requete = $pdo->prepare("SELECT p.*, c.nom AS categorie FROM products p LEFT JOIN categories c ON p.categorie_id = c.id WHERE p.nom LIKE ? OR p.marque LIKE ? ORDER BY p.marque ASC, p.nom ASC");
    $requete->execute(["%".$keyword."%", "%".$keyword."%"]);
    $products = $requete->fetchAll(PDO::FETCH_ASSOC);
} elseif(!empty($selectedBrand)){
    $requete = $pdo->prepare("SELECT p.*, c.nom AS categorie FROM products p LEFT JOIN categories c ON p.categorie_id = c.id WHERE p.marque = ? ORDER BY p.marque ASC, p.nom ASC");
    $requete->execute([$selectedBrand]);
    $products = $requete->fetchAll(PDO::FETCH_ASSOC);
} else {
    $products = $pdo->query("SELECT p.*, c.nom AS categorie FROM products p LEFT JOIN categories c ON p.categorie_id = c.id ORDER BY p.marque ASC, p.nom ASC")->fetchAll(PDO::FETCH_ASSOC);
}
$totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalCategories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$brands = $pdo->query("SELECT DISTINCT marque FROM products WHERE marque != '' ORDER BY marque ASC")->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Parfums - Elegance Casa</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/admin.css" rel="stylesheet">
</head>
<body>
<div class="admin-layout">
    <aside class="sidebar">
        <a href="dashboard.php" class="sidebar-brand"><img src="../assets/images/logo.png" alt="Elegance Casa"><div class="sidebar-brand-text"><span class="brand-name">Elegance</span><span class="brand-role">Admin</span></div></a>
        <div class="sidebar-section">
            <div class="sidebar-section-title">Menu principal</div>
            <a href="dashboard.php" class="sidebar-link"><i class="fas fa-th-large"></i> Dashboard</a>
            <a href="products.php" class="sidebar-link active"><i class="fas fa-spray-can"></i> Parfums <span class="badge-count"><?= $totalProducts ?></span></a>
            <a href="categories.php" class="sidebar-link"><i class="fas fa-layer-group"></i> Catégories</a>
            <a href="orders.php" class="sidebar-link"><i class="fas fa-shopping-bag"></i> Commandes</a>
            <a href="users.php" class="sidebar-link"><i class="fas fa-users"></i> Utilisateurs</a>
            <a href="messages.php" class="sidebar-link"><i class="fas fa-envelope"></i> Messages</a>
        </div>
        <div class="sidebar-divider"></div>
        <div class="sidebar-section">
            <div class="sidebar-section-title">Paramètres</div>
            <a href="../produits/list.php" class="sidebar-link" target="_blank"><i class="fas fa-external-link-alt"></i> Voir le site</a>
            <a href="../auth/logout.php" class="sidebar-link"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
        </div>
    </aside>
    <main class="main-content">
        <div class="topbar"><div class="topbar-left"><h1>Nos Parfums</h1></div><div class="topbar-actions"><a href="add_product.php" class="btn btn-primary"><i class="fas fa-plus"></i> Ajouter</a><button class="theme-toggle" onclick="toggleTheme()"><i class="fas fa-sun"></i></button></div></div>
        <div class="mini-stat-grid">
            <div class="mini-stat-card"><div class="mini-stat-icon purple"><i class="fas fa-spray-can"></i></div><div><div class="mini-stat-value"><?= $totalProducts ?></div><div class="mini-stat-label">Total parfums</div></div></div>
            <div class="mini-stat-card"><div class="mini-stat-icon green"><i class="fas fa-certificate"></i></div><div><div class="mini-stat-value"><?= count($brands) ?></div><div class="mini-stat-label">Marques</div></div></div>
            <div class="mini-stat-card"><div class="mini-stat-icon orange"><i class="fas fa-search"></i></div>
                <form method="GET" class="search-form-inline">
                    <input type="text" name="keyword" value="<?= $keyword ?>" placeholder="Rechercher un parfum ou marque..." class="search-input-full">
                </form>
            </div>
        </div>
        <div class="brand-tags">
            <a href="products.php" class="brand-tag <?= empty($selectedBrand) ? 'active' : '' ?>">Toutes</a>
            <?php foreach($brands as $brand){ ?>
                <a href="?brand=<?= urlencode($brand) ?>" class="brand-tag <?= $selectedBrand === $brand ? 'active' : '' ?>"><?= $brand ?></a>
            <?php } ?>
        </div>
        <div class="table-card"><table class="data-table"><thead><tr><th>ID</th><th>Marque</th><th>Nom</th><th>Catégorie</th><th>Prix</th><th>Stock</th><th>Actions</th></tr></thead><tbody>
            <?php foreach($products as $product){ ?>
                <tr><td><span class="table-id">#<?= $product['id'] ?></span></td><td><span class="badge info"><?= htmlspecialchars($product['marque']) ?></span></td><td class="table-name"><?= htmlspecialchars($product['nom']) ?></td><td><span class="badge category"><?= htmlspecialchars($product['categorie']) ?></span></td><td><strong><?= number_format($product['prix'], 2) ?> DH</strong></td>
                <td><?php if($product['stock'] > 5){ ?><span class="badge success"><?= $product['stock'] ?> en stock</span><?php }elseif($product['stock'] > 0){ ?><span class="badge warning"><?= $product['stock'] ?> en stock</span><?php }else{ ?><span class="badge danger">Rupture</span><?php }?></td>
                <td><div class="action-btn-group"><a href="edit_product.php?id=<?= $product['id'] ?>" class="btn btn-warning action-btn-sm"><i class="fas fa-edit"></i> Modifier</a><a href="remove_product.php?id=<?= $product['id'] ?>" class="btn btn-danger action-btn-sm" onclick="return confirm('Supprimer ce parfum ?')"><i class="fas fa-trash"></i></a></div></td></tr>
            <?php } ?></tbody></table></div>
    </main>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>
