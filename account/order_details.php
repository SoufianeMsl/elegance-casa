<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}
require '../CNX/db.php';

$userId = $_SESSION['user_id'];
$id = $_GET['id'] ?? 0;

$requete = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$requete->execute([$id, $userId]);
$order = $requete->fetch(PDO::FETCH_ASSOC);

if(!$order){
    header("Location: index.php");
    exit();
}

$requete = $pdo->prepare("
    SELECT od.*, p.nom AS produit_nom, p.image
    FROM order_details od
    INNER JOIN products p ON od.product_id = p.id
    WHERE od.order_id = ?
");
$requete->execute([$id]);
$items = $requete->fetchAll(PDO::FETCH_ASSOC);

$statusClass = 'pending';
if($order['statut'] === 'Confirmée') $statusClass = 'confirmed';
if($order['statut'] === 'Expédiée') $statusClass = 'shipped';
if($order['statut'] === 'Livrée') $statusClass = 'delivered';
if($order['statut'] === 'Annulée') $statusClass = 'cancelled';
?>
<!DOCTYPE html>
<html lang="fr" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commande #<?= $order['id'] ?> - Elegance Casa</title>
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

<div class="order-detail-layout">

    <a href="index.php" class="order-detail-back"><i class="fas fa-arrow-left"></i> Retour à mon compte</a>

    <div class="order-detail-header">
        <h1>Commande <span>#<?= $order['id'] ?></span></h1>
        <span class="order-detail-status <?= $statusClass ?>"><?= htmlspecialchars($order['statut']) ?></span>
    </div>

    <div class="order-detail-grid">
        <div class="order-detail-card">
            <h3><i class="fas fa-calendar"></i> Détails</h3>
            <div class="order-detail-row">
                <span class="order-detail-label">Date</span>
                <span class="order-detail-val"><?= date('d/m/Y à H:i', strtotime($order['date_commande'])) ?></span>
            </div>
            <div class="order-detail-row">
                <span class="order-detail-label">Statut</span>
                <span class="order-detail-val"><?= htmlspecialchars($order['statut']) ?></span>
            </div>
            <div class="order-detail-row">
                <span class="order-detail-label">Articles</span>
                <span class="order-detail-val"><?= count($items) ?> parfum(s)</span>
            </div>
        </div>
        <div class="order-detail-card">
            <h3><i class="fas fa-map-marker-alt"></i> Livraison</h3>
            <?php if(!empty($order['adresse_livraison'])){
                $addr = json_decode($order['adresse_livraison'], true);
            ?>
                <div class="order-detail-row">
                    <span class="order-detail-label">Adresse</span>
                    <span class="order-detail-val"><?= htmlspecialchars($addr['adresse'] ?? 'N/A') ?></span>
                </div>
                <div class="order-detail-row">
                    <span class="order-detail-label">Ville</span>
                    <span class="order-detail-val"><?= htmlspecialchars($addr['ville'] ?? 'N/A') ?></span>
                </div>
                <div class="order-detail-row">
                    <span class="order-detail-label">Province</span>
                    <span class="order-detail-val"><?= htmlspecialchars($addr['province'] ?? 'N/A') ?></span>
                </div>
                <div class="order-detail-row">
                    <span class="order-detail-label">Code postal</span>
                    <span class="order-detail-val"><?= htmlspecialchars($addr['code_postal'] ?? 'N/A') ?></span>
                </div>
            <?php }else{ ?>
                <div class="order-detail-row">
                    <span class="order-detail-label">Adresse</span>
                    <span class="order-detail-val">Non renseignée</span>
                </div>
            <?php } ?>
        </div>
    </div>

    <div class="order-items-card">
        <h3><i class="fas fa-box-open"></i> Parfums commandés</h3>
        <?php foreach($items as $item){ ?>
            <div class="order-item">
                <img src="../assets/images/<?= !empty($item['image']) ? htmlspecialchars($item['image']) : 'no-image.png' ?>" alt="" class="order-item-img">
                <div class="order-item-name"><?= htmlspecialchars($item['produit_nom']) ?></div>
                <div class="order-item-qty">x<?= $item['quantite'] ?></div>
                <div class="order-item-price"><?= number_format($item['prix'] * $item['quantite'], 2) ?> DH</div>
            </div>
        <?php } ?>
    </div>

    <div class="order-total-bar">
        <span class="total-label">Total payé</span>
        <span class="total-val"><?= number_format($order['total'], 2) ?> DH</span>
    </div>

</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>

<script src="../assets/js/main.js"></script>
<script src="../assets/js/motion-bg.js"></script>
</body>
</html>