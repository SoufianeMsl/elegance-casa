<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){ header("Location: ../auth/login.php"); exit(); }
require '../CNX/db.php';
$keyword = $_GET['keyword'] ?? "";
if (!empty($keyword)) {
    $requete = $pdo->prepare("SELECT o.*, u.nom FROM orders o INNER JOIN users u ON o.user_id = u.id WHERE o.id LIKE ? OR u.nom LIKE ? ORDER BY o.id DESC");
    $requete->execute(["%".$keyword."%", "%".$keyword."%"]);
    $orders = $requete->fetchAll(PDO::FETCH_ASSOC);
} else {
    $orders = $pdo->query("SELECT o.*, u.nom FROM orders o INNER JOIN users u ON o.user_id = u.id ORDER BY o.id DESC")->fetchAll(PDO::FETCH_ASSOC);
}
$totalOrders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$pendingOrders = $pdo->query("SELECT COUNT(*) FROM orders WHERE statut='En attente'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Gestion des Commandes - Elegance Casa</title><link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"><link href="../assets/css/admin.css" rel="stylesheet"></head>
<body>
<div class="admin-layout">
    <aside class="sidebar"><a href="dashboard.php" class="sidebar-brand"><img src="../assets/images/logo.png" alt="Elegance Casa"><div class="sidebar-brand-text"><span class="brand-name">Elegance</span><span class="brand-role">Admin</span></div></a><div class="sidebar-section"><div class="sidebar-section-title">Menu principal</div><a href="dashboard.php" class="sidebar-link"><i class="fas fa-th-large"></i> Dashboard</a><a href="products.php" class="sidebar-link"><i class="fas fa-spray-can"></i> Parfums</a><a href="categories.php" class="sidebar-link"><i class="fas fa-layer-group"></i> Catégories</a><a href="orders.php" class="sidebar-link active"><i class="fas fa-shopping-bag"></i> Commandes <span class="badge-count"><?= $totalOrders ?></span></a><a href="users.php" class="sidebar-link"><i class="fas fa-users"></i> Utilisateurs</a><a href="messages.php" class="sidebar-link"><i class="fas fa-envelope"></i> Messages</a></div><div class="sidebar-divider"></div><div class="sidebar-section"><div class="sidebar-section-title">Paramètres</div><a href="../produits/list.php" class="sidebar-link" target="_blank"><i class="fas fa-external-link-alt"></i> Voir le site</a><a href="../auth/logout.php" class="sidebar-link"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></div></aside>
    <main class="main-content">
        <div class="topbar"><div class="topbar-left"><h1>Commandes</h1></div><div class="topbar-actions"><button class="theme-toggle" onclick="toggleTheme()"><i class="fas fa-sun"></i></button></div></div>
        <div class="mini-stat-grid">
            <div class="mini-stat-card"><div class="mini-stat-icon blue"><i class="fas fa-shopping-bag"></i></div><div><div class="mini-stat-value"><?= $totalOrders ?></div><div class="mini-stat-label">Total commandes</div></div></div>
            <div class="mini-stat-card"><div class="mini-stat-icon orange"><i class="fas fa-clock"></i></div><div><div class="mini-stat-value"><?= $pendingOrders ?></div><div class="mini-stat-label">En attente</div></div></div>
            <div class="mini-stat-card"><div class="mini-stat-icon green"><i class="fas fa-check-circle"></i></div><div><div class="mini-stat-value"><?= $totalOrders - $pendingOrders ?></div><div class="mini-stat-label">Traitées</div></div></div>
        </div>
        <div class="table-card"><div class="table-header"><h3><i class="fas fa-list me-2"></i>Liste des commandes</h3><form method="GET" class="search-form-header"><input type="text" name="keyword" value="<?= $keyword ?>" placeholder="Rechercher une commande..."></form></div>
        <table class="data-table"><thead><tr><th>Commande</th><th>Client</th><th>Total</th><th>Statut</th><th>Actions</th></tr></thead><tbody>
            <?php foreach($orders as $order){ $sc='pending'; if($order['statut']==='Confirmée') $sc='confirmed'; if($order['statut']==='Annulée') $sc='cancelled'; ?>
                <tr><td><span class="order-id">#<?= $order['id'] ?></span></td><td class="table-name"><?= htmlspecialchars($order['nom']) ?></td><td><strong><?= number_format($order['total'], 2) ?> DH</strong></td><td><span class="order-status <?= $sc ?>"><?= $order['statut'] ?></span></td>
                <td><div class="action-btn-group"><a href="order_details.php?id=<?= $order['id'] ?>" class="btn btn-warning action-btn-sm"><i class="fas fa-eye"></i> Détails</a></div></td></tr>
            <?php } ?></tbody></table></div>
    </main>
</div>
<script src="../assets/js/main.js"></script>
</body></html>
