<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){ header("Location: ../auth/login.php"); exit(); }
require '../CNX/db.php';
$keyword = $_GET['keyword'] ?? "";
if (!empty($keyword)) {
    $requete = $pdo->prepare("SELECT * FROM users WHERE nom LIKE ? OR email LIKE ? ORDER BY id DESC");
    $requete->execute(["%".$keyword."%", "%".$keyword."%"]);
    $users = $requete->fetchAll(PDO::FETCH_ASSOC);
} else {
    $users = $pdo->query("SELECT * FROM users ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
}
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$admins = $pdo->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Gestion des Utilisateurs - Elegance Casa</title><link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"><link href="../assets/css/admin.css" rel="stylesheet"></head>
<body>
<div class="admin-layout">
    <aside class="sidebar"><a href="dashboard.php" class="sidebar-brand"><img src="../assets/images/logo.png" alt="Elegance Casa"><div class="sidebar-brand-text"><span class="brand-name">Elegance</span><span class="brand-role">Admin</span></div></a><div class="sidebar-section"><div class="sidebar-section-title">Menu principal</div><a href="dashboard.php" class="sidebar-link"><i class="fas fa-th-large"></i> Dashboard</a><a href="products.php" class="sidebar-link"><i class="fas fa-spray-can"></i> Parfums</a><a href="categories.php" class="sidebar-link"><i class="fas fa-layer-group"></i> Catégories</a><a href="orders.php" class="sidebar-link"><i class="fas fa-shopping-bag"></i> Commandes</a><a href="users.php" class="sidebar-link active"><i class="fas fa-users"></i> Utilisateurs <span class="badge-count"><?= $totalUsers ?></span></a><a href="messages.php" class="sidebar-link"><i class="fas fa-envelope"></i> Messages</a></div><div class="sidebar-divider"></div><div class="sidebar-section"><div class="sidebar-section-title">Paramètres</div><a href="../produits/list.php" class="sidebar-link" target="_blank"><i class="fas fa-external-link-alt"></i> Voir le site</a><a href="../auth/logout.php" class="sidebar-link"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></div></aside>
    <main class="main-content">
        <div class="topbar"><div class="topbar-left"><h1>Utilisateurs</h1></div><div class="topbar-actions"><button class="theme-toggle" onclick="toggleTheme()"><i class="fas fa-sun"></i></button></div></div>
        <div class="mini-stat-grid">
            <div class="mini-stat-card"><div class="mini-stat-icon blue"><i class="fas fa-users"></i></div><div><div class="mini-stat-value"><?= $totalUsers ?></div><div class="mini-stat-label">Total utilisateurs</div></div></div>
            <div class="mini-stat-card"><div class="mini-stat-icon green"><i class="fas fa-user-shield"></i></div><div><div class="mini-stat-value"><?= $admins ?></div><div class="mini-stat-label">Administrateurs</div></div></div>
            <div class="mini-stat-card"><div class="mini-stat-icon orange"><i class="fas fa-search"></i></div><form method="GET" class="search-form-inline"><input type="text" name="keyword" value="<?= $keyword ?>" placeholder="Rechercher un utilisateur..." class="search-input-full"></form></div>
        </div>
        <div class="table-card"><table class="data-table"><thead><tr><th>ID</th><th>Nom</th><th>Email</th><th>Rôle</th></tr></thead><tbody>
            <?php foreach($users as $u){ ?>
                <tr><td><span class="table-id">#<?= $u['id'] ?></span></td><td class="table-name"><?= htmlspecialchars($u['nom']) ?></td><td><?= htmlspecialchars($u['email']) ?></td><td><span class="badge <?= ($u['role']==='admin')?'danger':'info' ?>"><?= $u['role'] ?></span></td></tr>
            <?php } ?></tbody></table></div>
    </main>
</div>
<script src="../assets/js/main.js"></script>
</body></html>
