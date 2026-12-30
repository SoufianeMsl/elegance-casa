<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){ header("Location: ../auth/login.php"); exit(); }
require '../CNX/db.php';

// Handle Add
if(isset($_POST['add_category'])){
    $nom = trim($_POST['nom']);
    if(!empty($nom)){
        $check = $pdo->prepare("SELECT id FROM categories WHERE nom = ?");
        $check->execute([$nom]);
        if(!$check->fetch()){
            $pdo->prepare("INSERT INTO categories (nom) VALUES (?)")->execute([$nom]);
        }
    }
    header("Location: categories.php"); exit();
}

// Handle Delete
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $count = $pdo->prepare("SELECT COUNT(*) FROM products WHERE categorie_id = ?");
    $count->execute([$id]);
    if($count->fetchColumn() == 0){
        $pdo->prepare("DELETE FROM categories WHERE id = ?")->execute([$id]);
    }
    header("Location: categories.php"); exit();
}

// Handle Edit
if(isset($_POST['edit_category'])){
    $id = intval($_POST['cat_id']);
    $nom = trim($_POST['nom']);
    if(!empty($nom)){
        $pdo->prepare("UPDATE categories SET nom = ? WHERE id = ?")->execute([$nom, $id]);
    }
    header("Location: categories.php"); exit();
}

$categories = $pdo->query("
    SELECT c.*, COUNT(p.id) AS product_count 
    FROM categories c 
    LEFT JOIN products p ON p.categorie_id = c.id 
    GROUP BY c.id 
    ORDER BY c.nom ASC
")->fetchAll(PDO::FETCH_ASSOC);

$totalCategories = count($categories);
$totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Catégories - Elegance Casa</title>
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
            <a href="products.php" class="sidebar-link"><i class="fas fa-spray-can"></i> Parfums <span class="badge-count"><?= $totalProducts ?></span></a>
            <a href="categories.php" class="sidebar-link active"><i class="fas fa-layer-group"></i> Catégories <span class="badge-count"><?= $totalCategories ?></span></a>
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
        <div class="topbar"><div class="topbar-left"><h1>Catégories</h1></div><div class="topbar-actions"><button class="theme-toggle" onclick="toggleTheme()"><i class="fas fa-sun"></i></button></div></div>
        <div class="mini-stat-grid">
            <div class="mini-stat-card"><div class="mini-stat-icon purple"><i class="fas fa-layer-group"></i></div><div><div class="mini-stat-value"><?= $totalCategories ?></div><div class="mini-stat-label">Total catégories</div></div></div>
            <div class="mini-stat-card"><div class="mini-stat-icon green"><i class="fas fa-spray-can"></i></div><div><div class="mini-stat-value"><?= $totalProducts ?></div><div class="mini-stat-label">Total parfums</div></div></div>
        </div>

        <div class="form-card" style="margin-bottom:20px;">
            <div class="table-header"><h3><i class="fas fa-plus me-2"></i>Ajouter une catégorie</h3></div>
            <form method="POST" style="display:flex;gap:10px;padding:15px 20px;align-items:end;">
                <div class="form-group" style="flex:1;margin:0;">
                    <label><i class="fas fa-tag"></i> Nom de la catégorie</label>
                    <input type="text" name="nom" placeholder="Ex: Eau de Toilette" required style="width:100%;">
                </div>
                <button type="submit" name="add_category" class="btn btn-primary" style="height:42px;"><i class="fas fa-plus"></i> Ajouter</button>
            </form>
        </div>

        <div class="table-card">
            <div class="table-header"><h3><i class="fas fa-list me-2"></i>Liste des catégories</h3></div>
            <table class="data-table">
                <thead><tr><th>ID</th><th>Nom</th><th>Parfums</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach($categories as $cat){ ?>
                        <tr>
                            <td><span class="table-id">#<?= $cat['id'] ?></span></td>
                            <td class="table-name" id="cat-name-<?= $cat['id'] ?>"><?= htmlspecialchars($cat['nom']) ?></td>
                            <td><span class="badge info"><?= $cat['product_count'] ?> parfum(s)</span></td>
                            <td>
                                <div class="action-btn-group">
                                    <button class="btn btn-warning action-btn-sm" onclick="document.getElementById('edit-form-<?= $cat['id'] ?>').style.display='flex';this.style.display='none';"><i class="fas fa-edit"></i> Modifier</button>
                                    <?php if($cat['product_count'] == 0){ ?>
                                        <a href="?delete=<?= $cat['id'] ?>" class="btn btn-danger action-btn-sm" onclick="return confirm('Supprimer cette catégorie ?')"><i class="fas fa-trash"></i></a>
                                    <?php }else{ ?>
                                        <span class="btn btn-danger action-btn-sm" style="opacity:0.5;cursor:not-allowed;" title="Impossible: contient des parfums"><i class="fas fa-trash"></i></span>
                                    <?php } ?>
                                </div>
                                <form method="POST" id="edit-form-<?= $cat['id'] ?>" style="display:none;gap:8px;margin-top:8px;align-items:center;">
                                    <input type="hidden" name="cat_id" value="<?= $cat['id'] ?>">
                                    <input type="text" name="nom" value="<?= htmlspecialchars($cat['nom']) ?>" required style="padding:6px 10px;border-radius:6px;border:1px solid var(--border);background:var(--card-bg);color:var(--text);flex:1;">
                                    <button type="submit" name="edit_category" class="btn btn-primary action-btn-sm"><i class="fas fa-save"></i></button>
                                    <button type="button" class="btn btn-warning action-btn-sm" onclick="this.closest('form').style.display='none';document.getElementById('cat-name-<?= $cat['id'] ?>').closest('tr').querySelector('.action-btn-group .btn-warning').style.display='';"><i class="fas fa-times"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                    <?php if(empty($categories)){ ?>
                        <tr><td colspan="4" style="text-align:center;padding:40px;color:var(--text-muted);"><i class="fas fa-layer-group" style="font-size:2rem;display:block;margin-bottom:10px;"></i>Aucune catégorie</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </main>
</div>
<script src="../assets/js/main.js"></script>
</body>
</html>
