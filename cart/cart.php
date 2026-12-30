<?php
session_start();
require '../CNX/db.php';

if(isset($_GET['action']) && isset($_GET['id'])){
    $action = $_GET['action'];
    $id = $_GET['id'];
    if($action === 'increase' && isset($_SESSION['cart'][$id])){
        $_SESSION['cart'][$id]++;
    } elseif($action === 'decrease' && isset($_SESSION['cart'][$id])){
        $_SESSION['cart'][$id]--;
        if($_SESSION['cart'][$id] <= 0){
            unset($_SESSION['cart'][$id]);
        }
    }
    header("Location: cart.php");
    exit();
}

$cart = $_SESSION['cart'] ?? [];
$total = 0;
$itemCount = 0;

$cartProducts = [];
if(!empty($cart)){
    foreach($cart as $id => $quantity){
        $requete = $pdo->prepare("SELECT p.*, c.nom AS categorie FROM products p LEFT JOIN categories c ON p.categorie_id = c.id WHERE p.id = ?");
        $requete->execute([$id]);
        $product = $requete->fetch(PDO::FETCH_ASSOC);
        if($product){
            $product['quantity'] = $quantity;
            $product['subtotal'] = $product['prix'] * $quantity;
            $total += $product['subtotal'];
            $itemCount += $quantity;
            $cartProducts[] = $product;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Panier - Elegance Casa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/navbar.css" rel="stylesheet">
    <link href="../assets/css/cart.css" rel="stylesheet">
    <link href="../assets/css/motion-bg.css" rel="stylesheet">
</head>

<body>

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

<div class="container">

    <div class="cart-header">
        <h1><i class="fas fa-shopping-cart me-2"></i>Mon Panier</h1>
        <?php if(!empty($cartProducts)){ ?>
            <p>Voici les parfums que vous avez sélectionnés</p>
            <span class="cart-count"><i class="fas fa-spray-can"></i> <?= $itemCount ?> parfum(s)</span>
        <?php } ?>
    </div>

    <?php if(empty($cartProducts)){ ?>

        <div class="cart-empty">
            <div class="cart-empty-icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <h2>Votre panier est vide</h2>
            <p>Explorez notre collection de parfums et trouvez votre signature olfactive</p>
            <a href="../produits/list.php" class="btn-shop">
                <i class="fas fa-spray-can"></i> Découvrir nos parfums
            </a>
        </div>

    <?php }else{ ?>

        <div class="cart-layout">

            <div class="cart-items">
                <?php foreach($cartProducts as $product){ ?>
                    <div class="cart-item tilt-3d">
                        <div class="cart-item-img">
                            <img src="../assets/images/<?= $product['image'] ?>" alt="<?= htmlspecialchars($product['nom']) ?>" loading="lazy">
                        </div>
                        <div class="cart-item-info">
                            <span class="cart-item-category"><?= htmlspecialchars($product['categorie'] ?? '') ?></span>
                            <h4 class="cart-item-title"><?= htmlspecialchars($product['nom']) ?></h4>
                            <span class="cart-item-price"><?= number_format($product['prix'], 2) ?> DH</span>
                        </div>
                        <div class="cart-item-actions">
                            <div class="cart-qty">
                                <a href="?action=decrease&id=<?= $product['id'] ?>"><i class="fas fa-minus"></i></a>
                                <span><?= $product['quantity'] ?></span>
                                <a href="?action=increase&id=<?= $product['id'] ?>"><i class="fas fa-plus"></i></a>
                            </div>
                            <span class="cart-item-subtotal"><?= number_format($product['subtotal'], 2) ?> DH</span>
                            <a href="remove_from_cart.php?id=<?= $product['id'] ?>" class="btn-remove">
                                <i class="fas fa-trash-alt"></i> Supprimer
                            </a>
                        </div>
                    </div>
                <?php } ?>
            </div>

            <div class="cart-summary">
                <h3 class="summary-title"><i class="fas fa-receipt me-2"></i>Résumé de la commande</h3>

                <div class="summary-rows">
                    <div class="summary-row">
                        <span class="label">Sous-total</span>
                        <span class="value"><?= number_format($total, 2) ?> DH</span>
                    </div>
                    <div class="summary-row discount">
                        <span class="label">Remise</span>
                        <span class="value">-0.00 DH</span>
                    </div>
                    <div class="summary-row">
                        <span class="label">Livraison</span>
                        <span class="value">Gratuit</span>
                    </div>
                    <div class="summary-row total">
                        <span class="label">Total</span>
                        <span class="value"><?= number_format($total, 2) ?> DH</span>
                    </div>
                </div>

                <div class="promo-input">
                    <input type="text" placeholder="Code promo">
                    <button>Appliquer</button>
                </div>

                <a href="checkout.php" class="btn-checkout">
                    <i class="fas fa-lock"></i> Passer la commande
                </a>

                <a href="../produits/list.php" class="btn-continue">
                    <i class="fas fa-arrow-left"></i> Continuer les achats
                </a>

                <div class="trust-badges">
                    <div class="trust-badge">
                        <i class="fas fa-shield-alt"></i>
                        <span>Paiement sécurisé SSL</span>
                    </div>
                    <div class="trust-badge">
                        <i class="fas fa-undo"></i>
                        <span>Garantie satisfait ou remboursé 14 jours</span>
                    </div>
                    <div class="trust-badge">
                        <i class="fas fa-infinity"></i>
                        <span>Parfums de qualité premium</span>
                    </div>
                    <div class="trust-badge">
                        <i class="fas fa-certificate"></i>
                        <span>Fabrication artisanale</span>
                    </div>
                </div>
            </div>

        </div>

    <?php } ?>

</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>

<script src="../assets/js/main.js"></script>
<script src="../assets/js/motion-bg.js"></script>

</body>
</html>
