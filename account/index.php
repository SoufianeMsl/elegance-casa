<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}
require '../CNX/db.php';

$userId = $_SESSION['user_id'];

$requete = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$requete->execute([$userId]);
$user = $requete->fetch(PDO::FETCH_ASSOC);

$requete = $pdo->prepare("
    SELECT o.*, 
    (SELECT COUNT(*) FROM order_details WHERE order_id = o.id) AS nb_items
    FROM orders o 
    WHERE o.user_id = ? 
    ORDER BY o.id DESC
");
$requete->execute([$userId]);
$orders = $requete->fetchAll(PDO::FETCH_ASSOC);

$requete = $pdo->prepare("SELECT IFNULL(SUM(total),0) AS total_depense FROM orders WHERE user_id = ?");
$requete->execute([$userId]);
$totalDepense = $requete->fetch(PDO::FETCH_ASSOC)['total_depense'];

$requete = $pdo->prepare("SELECT COUNT(*) AS nb_commandes FROM orders WHERE user_id = ?");
$requete->execute([$userId]);
$nbCommandes = $requete->fetch(PDO::FETCH_ASSOC)['nb_commandes'];

$success = $_GET['success'] ?? '';
$erreur = $_GET['erreur'] ?? '';
?>
<!DOCTYPE html>
<html lang="fr" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Compte - Elegance Casa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/navbar.css" rel="stylesheet">
    <link href="../assets/css/base.css" rel="stylesheet">
    <link href="../assets/css/account.css" rel="stylesheet">
    <link href="../assets/css/motion-bg.css" rel="stylesheet">
</head>
<body>

<div class="loading-screen"><div class="loading-logo"></div></div>

<?php $base_path = '../'; $active_page = ''; include __DIR__ . '/../partials/navbar.php'; ?>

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

<div class="account-layout">

    <?php if(!empty($success)){ ?>
        <div class="msg-success"><i class="fas fa-circle-check"></i> <?= htmlspecialchars($success) ?></div>
    <?php } ?>
    <?php if(!empty($erreur)){ ?>
        <div class="msg-error"><i class="fas fa-circle-exclamation"></i> <?= htmlspecialchars($erreur) ?></div>
    <?php } ?>

    <div class="account-header">
        <div class="account-avatar"><?= strtoupper(substr($user['prenom'] ?? $user['nom'], 0, 1)) ?></div>
        <div class="account-info">
            <h2><?= htmlspecialchars($user['prenom'].' '.$user['nom']) ?></h2>
            <p class="account-email"><?= htmlspecialchars($user['email']) ?></p>
            <p>Membre depuis <?= date('d/m/Y', strtotime($user['date_creation'])) ?></p>
        </div>
    </div>

    <div class="account-stats">
        <div class="account-stat-card">
            <div class="stat-icon purple"><i class="fas fa-shopping-bag"></i></div>
            <div class="account-stat-val"><?= $nbCommandes ?></div>
            <div class="account-stat-label">Commandes</div>
        </div>
        <div class="account-stat-card">
            <div class="stat-icon green"><i class="fas fa-coins"></i></div>
            <div class="account-stat-val"><?= number_format($totalDepense, 0) ?> DH</div>
            <div class="account-stat-label">Total dépensé</div>
        </div>
        <div class="account-stat-card">
            <div class="stat-icon blue"><i class="fas fa-spray-can"></i></div>
            <div class="account-stat-val"><?= $nbCommandes > 0 ? $nbCommandes : 0 ?></div>
            <div class="account-stat-label">Parfums</div>
        </div>
    </div>

    <div class="account-actions">
        <a href="edit_profile.php" class="account-action-btn primary"><i class="fas fa-pen"></i> Modifier mon profil</a>
        <a href="../produits/list.php" class="account-action-btn outline"><i class="fas fa-plus"></i> Découvrir des parfums</a>
    </div>

    <div class="account-section-title"><i class="fas fa-clock-rotate-left"></i> Historique des commandes</div>

    <?php if(empty($orders)){ ?>
        <div class="empty-state">
            <i class="fas fa-bag-shopping"></i>
            <p>Aucune commande pour l'instant.</p>
        </div>
    <?php }else{ ?>
        <?php foreach($orders as $order){
            $statusClass = 'pending';
            if($order['statut'] === 'Confirmée') $statusClass = 'confirmed';
            if($order['statut'] === 'Expédiée') $statusClass = 'shipped';
            if($order['statut'] === 'Livrée') $statusClass = 'delivered';
            if($order['statut'] === 'Annulée') $statusClass = 'cancelled';
        ?>
            <div class="order-card">
                <div class="order-left">
                    <div>
                        <div class="order-num">#<?= $order['id'] ?></div>
                        <div class="order-date"><?= date('d/m/Y H:i', strtotime($order['date_commande'])) ?></div>
                    </div>
                </div>
                <div class="order-right">
                    <span class="order-status-badge <?= $statusClass ?>"><?= htmlspecialchars($order['statut']) ?></span>
                    <div class="order-total-val"><?= number_format($order['total'], 2) ?> DH</div>
                    <a href="order_details.php?id=<?= $order['id'] ?>" class="order-view-btn"><i class="fas fa-eye"></i> Détails</a>
                </div>
            </div>
        <?php } ?>
    <?php } ?>

</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>

<script src="../assets/js/main.js"></script>
<script src="../assets/js/motion-bg.js"></script>
</body>
</html>