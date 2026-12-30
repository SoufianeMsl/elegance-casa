<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){ header("Location: ../auth/login.php"); exit(); }
require '../CNX/db.php';
$id = $_GET['id'] ?? 0;
$requete = $pdo->prepare("SELECT o.*, u.nom, u.email FROM orders o INNER JOIN users u ON o.user_id = u.id WHERE o.id = ?"); $requete->execute([$id]); $order = $requete->fetch(PDO::FETCH_ASSOC);
if (!$order) { header("Location: orders.php"); exit(); }
$items = $pdo->prepare("SELECT oi.*, p.nom AS nom_produit FROM order_details oi INNER JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?"); $items->execute([$id]); $items = $items->fetchAll(PDO::FETCH_ASSOC);
if(isset($_POST['update_status'])){
    $newStatus = $_POST['statut'];
    $pdo->prepare("UPDATE orders SET statut = ? WHERE id = ?")->execute([$newStatus, $id]);
    header("Location: order_details.php?id=".$id); exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Détails Commande #<?= $order['id'] ?> - Elegance Casa</title><link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"><link href="../assets/css/admin.css" rel="stylesheet"></head>
<body>
<div class="admin-layout">
    <aside class="sidebar"><a href="dashboard.php" class="sidebar-brand"><img src="../assets/images/logo.png" alt="Elegance Casa"><div class="sidebar-brand-text"><span class="brand-name">Elegance</span><span class="brand-role">Admin</span></div></a><div class="sidebar-section"><div class="sidebar-section-title">Menu principal</div><a href="dashboard.php" class="sidebar-link"><i class="fas fa-th-large"></i> Dashboard</a><a href="products.php" class="sidebar-link"><i class="fas fa-spray-can"></i> Parfums</a><a href="categories.php" class="sidebar-link"><i class="fas fa-layer-group"></i> Catégories</a><a href="orders.php" class="sidebar-link active"><i class="fas fa-shopping-bag"></i> Commandes</a><a href="users.php" class="sidebar-link"><i class="fas fa-users"></i> Utilisateurs</a><a href="messages.php" class="sidebar-link"><i class="fas fa-envelope"></i> Messages</a></div><div class="sidebar-divider"></div><div class="sidebar-section"><div class="sidebar-section-title">Paramètres</div><a href="../produits/list.php" class="sidebar-link" target="_blank"><i class="fas fa-external-link-alt"></i> Voir le site</a><a href="../auth/logout.php" class="sidebar-link"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></div></aside>
    <main class="main-content">
        <div class="topbar"><div class="topbar-left"><h1>Commande #<?= $order['id'] ?></h1></div><div class="topbar-actions"><a href="orders.php" class="btn btn-warning"><i class="fas fa-arrow-left"></i> Retour</a><button class="theme-toggle" onclick="toggleTheme()"><i class="fas fa-sun"></i></button></div></div>
        <div class="content-grid order-details-grid">
            <div class="form-card">
                <div class="table-header"><h3><i class="fas fa-info-circle me-2"></i>Informations client</h3></div>
                <div class="order-info-grid">
                    <div class="info-item"><label>Nom</label><span><?= htmlspecialchars($order['nom']) ?></span></div>
                    <div class="info-item"><label>Email</label><span><?= htmlspecialchars($order['email']) ?></span></div>
                    <div class="info-item"><label>Commande</label><span>#<?= $order['id'] ?></span></div>
                    <div class="info-item"><label>Statut</label><span class="order-status <?= ($order['statut']==='Confirmée')?'confirmed':(($order['statut']==='Annulée')?'cancelled':'pending') ?>"><?= htmlspecialchars($order['statut']) ?></span></div>
                    <div class="info-item"><label>Total</label><span class="revenue-highlight"><?= number_format($order['total'], 2) ?> DH</span></div>
                </div>
                <div class="status-update-section" style="margin-top:20px;">
                    <h4>Modifier le statut</h4>
                    <form method="POST" class="status-form">
                        <select name="statut">
                            <option value="En attente" <?= ($order['statut']==='En attente')?'selected':'' ?>>En attente</option>
                            <option value="Confirmée" <?= ($order['statut']==='Confirmée')?'selected':'' ?>>Confirmée</option>
                            <option value="Annulée" <?= ($order['statut']==='Annulée')?'selected':'' ?>>Annulée</option>
                        </select>
                        <button type="submit" name="update_status" class="btn btn-primary"><i class="fas fa-save"></i> Mettre à jour</button>
                    </form>
                </div>
            </div>
            <div class="table-card">
                <div class="table-header"><h3><i class="fas fa-box-open me-2"></i>Articles commandés</h3></div>
                <table class="data-table"><thead><tr><th>Parfum</th><th>Prix unitaire</th><th>Quantité</th><th>Sous-total</th></tr></thead><tbody>
                    <?php foreach($items as $item){ ?>
                        <tr><td class="table-name"><?= $item['nom_produit'] ?></td><td><strong><?= number_format($item['prix'], 2) ?> DH</strong></td><td><?= $item['quantite'] ?></td><td><strong><?= number_format($item['prix'] * $item['quantite'], 2) ?> DH</strong></td></tr>
                    <?php } ?></tbody></table>
            </div>
        </div>
    </main>
</div>
<script src="../assets/js/main.js"></script>
</body></html>
