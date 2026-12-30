<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){ header("Location: ../auth/login.php"); exit(); }
require '../CNX/db.php';

$totalMessages = $pdo->query("SELECT COUNT(*) FROM messages")->fetchColumn();
$unreadMessages = $pdo->query("SELECT COUNT(*) FROM messages WHERE lu = 0")->fetchColumn();

$keyword = $_GET['keyword'] ?? "";
if (!empty($keyword)) {
    $requete = $pdo->prepare("SELECT * FROM messages WHERE nom LIKE ? OR email LIKE ? OR sujet LIKE ? ORDER BY date_created DESC");
    $requete->execute(["%".$keyword."%", "%".$keyword."%", "%".$keyword."%"]);
    $messages = $requete->fetchAll(PDO::FETCH_ASSOC);
} else {
    $messages = $pdo->query("SELECT * FROM messages ORDER BY date_created DESC")->fetchAll(PDO::FETCH_ASSOC);
}

if(isset($_GET['delete'])){
    $pdo->prepare("DELETE FROM messages WHERE id = ?")->execute([$_GET['delete']]);
    header("Location: messages.php"); exit();
}
if(isset($_GET['read'])){
    $pdo->prepare("UPDATE messages SET lu = 1 WHERE id = ? AND lu = 0")->execute([$_GET['read']]);
    header("Location: messages.php"); exit();
}
if(isset($_GET['mark_all'])){
    $pdo->exec("UPDATE messages SET lu = 1 WHERE lu = 0");
    header("Location: messages.php"); exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Messages - Elegance Casa</title><link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"><link href="../assets/css/admin.css" rel="stylesheet"></head>
<body>
<div class="admin-layout">
    <aside class="sidebar"><a href="dashboard.php" class="sidebar-brand"><img src="../assets/images/logo.png" alt="Elegance Casa"><div class="sidebar-brand-text"><span class="brand-name">Elegance</span><span class="brand-role">Admin</span></div></a><div class="sidebar-section"><div class="sidebar-section-title">Menu principal</div><a href="dashboard.php" class="sidebar-link"><i class="fas fa-th-large"></i> Dashboard</a><a href="products.php" class="sidebar-link"><i class="fas fa-spray-can"></i> Parfums</a><a href="categories.php" class="sidebar-link"><i class="fas fa-layer-group"></i> Catégories</a><a href="orders.php" class="sidebar-link"><i class="fas fa-shopping-bag"></i> Commandes</a><a href="users.php" class="sidebar-link"><i class="fas fa-users"></i> Utilisateurs</a><a href="messages.php" class="sidebar-link active"><i class="fas fa-envelope"></i> Messages <span class="badge-count"><?= $unreadMessages ?></span></a></div><div class="sidebar-divider"></div><div class="sidebar-section"><div class="sidebar-section-title">Paramètres</div><a href="../produits/list.php" class="sidebar-link" target="_blank"><i class="fas fa-external-link-alt"></i> Voir le site</a><a href="../auth/logout.php" class="sidebar-link"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></div></aside>
    <main class="main-content">
        <div class="topbar"><div class="topbar-left"><h1>Messages</h1></div><div class="topbar-actions"><button class="theme-toggle" onclick="toggleTheme()"><i class="fas fa-sun"></i></button></div></div>
        <div class="mini-stat-grid">
            <div class="mini-stat-card"><div class="mini-stat-icon blue"><i class="fas fa-envelope"></i></div><div><div class="mini-stat-value"><?= $totalMessages ?></div><div class="mini-stat-label">Total messages</div></div></div>
            <div class="mini-stat-card"><div class="mini-stat-icon orange"><i class="fas fa-envelope-open"></i></div><div><div class="mini-stat-value"><?= $unreadMessages ?></div><div class="mini-stat-label">Non lus</div></div></div>
            <div class="mini-stat-card"><div class="mini-stat-icon green"><i class="fas fa-check-circle"></i></div><div><div class="mini-stat-value"><?= $totalMessages - $unreadMessages ?></div><div class="mini-stat-label">Lus</div></div></div>
        </div>
        <?php if($unreadMessages > 0){ ?>
            <div style="margin-bottom:15px;">
                <a href="?mark_all=1" class="btn btn-warning" style="padding:8px 16px;border-radius:8px;text-decoration:none;font-size:0.85rem;"><i class="fas fa-check-double"></i> Tout marquer comme lu</a>
            </div>
        <?php } ?>
        <div class="table-card"><div class="table-header"><h3><i class="fas fa-list me-2"></i>Liste des messages</h3><form method="GET" class="search-form-header"><input type="text" name="keyword" value="<?= htmlspecialchars($keyword) ?>" placeholder="Rechercher un message..."></form></div>
        <table class="data-table"><thead><tr><th>Nom</th><th>Email</th><th>Sujet</th><th>Message</th><th>Date</th><th>Actions</th></tr></thead><tbody>
            <?php foreach($messages as $msg){ ?>
                <tr style="<?= $msg['lu'] ? '' : 'background:rgba(102,126,234,0.05);' ?>">
                    <td class="table-name"><?= htmlspecialchars($msg['nom']) ?></td>
                    <td><?= htmlspecialchars($msg['email']) ?></td>
                    <td><span class="order-status pending"><?= ucfirst(htmlspecialchars($msg['sujet'])) ?></span></td>
                    <td style="max-width:300px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= htmlspecialchars($msg['contenu']) ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($msg['date_created'])) ?></td>
                    <td><div class="action-btn-group">
                        <?php if(!$msg['lu']){ ?>
                            <a href="?read=<?= $msg['id'] ?>" class="btn btn-warning action-btn-sm" title="Marquer comme lu"><i class="fas fa-envelope-open"></i></a>
                        <?php } ?>
                        <a href="?delete=<?= $msg['id'] ?>" class="btn btn-danger action-btn-sm" title="Supprimer" onclick="return confirm('Supprimer ce message ?')"><i class="fas fa-trash"></i></a>
                    </div></td>
                </tr>
            <?php } ?>
            <?php if(empty($messages)){ ?>
                <tr><td colspan="6" style="text-align:center;padding:40px;color:var(--text-muted);"><i class="fas fa-inbox" style="font-size:2rem;display:block;margin-bottom:10px;"></i>Aucun message</td></tr>
            <?php } ?>
        </tbody></table></div>
    </main>
</div>
<script src="../assets/js/main.js"></script>
</body></html>
