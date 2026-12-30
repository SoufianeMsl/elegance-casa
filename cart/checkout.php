<?php
session_start();
require '../CNX/db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}

$cart = $_SESSION['cart'] ?? [];
if(empty($cart)){
    header("Location: cart.php");
    exit();
}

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

$success = false;
$order_id = null;

if(isset($_POST['valider'])){
    $user_id = $_SESSION['user_id'];
    $adresse = $_POST['adresse'] ?? '';
    $ville = $_POST['ville'] ?? '';
    $province = $_POST['province'] ?? '';
    $code_postal = $_POST['code_postal'] ?? '';
    $pays = $_POST['pays'] ?? 'Maroc';
    $adresse_complete = "$adresse, $ville, $province $code_postal, $pays";

    $stockOk = true;
    foreach($cartProducts as $product){
        if($product['stock'] < $product['quantity']){
            $stockOk = false;
            break;
        }
    }

    if(!$stockOk){
        $erreur = "Un ou plusieurs produits ne sont plus en stock suffisant.";
    }else{
        $requete = $pdo->prepare("INSERT INTO orders(user_id, total, statut, adresse_livraison) VALUES(?, ?, 'En attente', ?)");
        $requete->execute([$user_id, $total, $adresse_complete]);
        $order_id = $pdo->lastInsertId();
        foreach($cartProducts as $product){
            $id = $product['id'];
            $quantity = $product['quantity'];
            $requete = $pdo->prepare("INSERT INTO order_details(order_id, product_id, quantite, prix) VALUES(?, ?, ?, ?)");
            $requete->execute([$order_id, $id, $quantity, $product['prix']]);
            $requete = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
            $requete->execute([$quantity, $id]);
        }
        unset($_SESSION['cart']);
        $success = true;
    }
}

$user = null;
if(isset($_SESSION['user_id'])){
    $u = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $u->execute([$_SESSION['user_id']]);
    $user = $u->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Elegance Casa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/navbar.css" rel="stylesheet">
    <link href="../assets/css/checkout.css" rel="stylesheet">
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

<?php if($success){ ?>

    <div class="success-page">
        <div class="success-icon">
            <i class="fas fa-check"></i>
        </div>
        <h1>Commande confirmée !</h1>
        <p>Merci pour votre achat. Votre commande a été enregistrée avec succès. Vous recevrez un email de confirmation sous peu.</p>
        <div class="success-order-id">
            <i class="fas fa-receipt"></i> Commande #<?= $order_id ?>
        </div>
        <div class="success-actions">
            <a href="../produits/list.php" class="btn-success-shop">
                <i class="fas fa-spray-can"></i> Découvrir d'autres parfums
            </a>
            <a href="../produits/list.php" class="btn-success-home">
                <i class="fas fa-home"></i> Retour à l'accueil
            </a>
        </div>
    </div>

<?php }else{ ?>

    <?php if(!empty($erreur)){ ?>
        <div class="msg-error"><i class="fas fa-circle-exclamation"></i> <?= $erreur ?></div>
    <?php } ?>

    <div class="checkout-steps">
        <div class="step done">
            <span class="step-number"><i class="fas fa-check"></i></span>
            <span class="step-label">Panier</span>
        </div>
        <div class="step-line done"></div>
        <div class="step active">
            <span class="step-number">2</span>
            <span class="step-label">Informations</span>
        </div>
        <div class="step-line"></div>
        <div class="step">
            <span class="step-number">3</span>
            <span class="step-label">Paiement</span>
        </div>
        <div class="step-line"></div>
        <div class="step">
            <span class="step-number">4</span>
            <span class="step-label">Confirmation</span>
        </div>
    </div>

    <form method="POST">
    <div class="checkout-layout">

        <div class="checkout-form-card">

            <h2 class="form-title"><i class="fas fa-user-circle"></i> Informations personnelles</h2>

            <div class="form-row">
                <div class="form-group">
                    <label>Nom complet</label>
                    <input type="text" value="<?= ($user['nom'] ?? '') ?>" placeholder="Votre nom" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" value="<?= ($user['email'] ?? '') ?>" placeholder="votre@email.com" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Téléphone</label>
                    <input type="tel" placeholder="+212 6XX XXX XXX">
                </div>
                <div class="form-group">
                    <label>Ville</label>
                    <input type="text" placeholder="Casablanca">
                </div>
            </div>

            <div class="form-section-label"><i class="fas fa-truck me-2"></i>Adresse de livraison</div>

            <div class="form-group">
                <label>Adresse complète</label>
                <input type="text" name="adresse" placeholder="Numéro et nom de rue" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Ville</label>
                    <input type="text" name="ville" placeholder="Casablanca" required>
                </div>
                <div class="form-group">
                    <label>Province / Région</label>
                    <input type="text" name="province" placeholder="Casablanca-Settat">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Code postal</label>
                    <input type="text" name="code_postal" placeholder="20000">
                </div>
                <div class="form-group">
                    <label>Pays</label>
                    <input type="text" name="pays" value="Maroc" required>
                </div>
            </div>

            <div class="form-section-label"><i class="fas fa-money-bill-wave me-2"></i>Mode de paiement</div>

            <div class="payment-methods">
                <div class="payment-method active">
                    <i class="fas fa-money-bill-wave"></i>
                    <span>Paiement à la livraison</span>
                </div>
            </div>

            <div style="padding:16px 20px;background:rgba(72,187,120,0.08);border:1px solid rgba(72,187,120,0.2);border-radius:12px;margin-top:12px;">
                <p style="margin:0;color:var(--text-secondary);font-size:0.9rem;"><i class="fas fa-info-circle" style="color:#48bb78;"></i> Vous réglez votre commande en espèces ou par carte bancaire directement à la livraison.</p>
            </div>

        </div>

        <div class="checkout-summary">
            <h3 class="summary-title"><i class="fas fa-receipt me-2"></i>Votre commande</h3>

            <div class="summary-items">
                <?php foreach($cartProducts as $product){ ?>
                    <div class="summary-item">
                        <div class="summary-item-img">
                            <img src="../assets/images/<?= $product['image'] ?>" alt="<?= $product['nom'] ?>" loading="lazy">
                        </div>
                        <div class="summary-item-info">
                            <div class="summary-item-name"><?= $product['nom'] ?></div>
                            <div class="summary-item-qty">Qté: <?= $product['quantity'] ?></div>
                        </div>
                        <div class="summary-item-price"><?= number_format($product['subtotal'], 2) ?> DH</div>
                    </div>
                <?php } ?>
            </div>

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
            </div>

            <div class="summary-total">
                <span class="label">Total à payer</span>
                <span class="value"><?= number_format($total, 2) ?> DH</span>
            </div>

            <button type="submit" name="valider" class="btn-pay">
                <i class="fas fa-lock"></i> Payer <?= number_format($total, 2) ?> DH
            </button>

            <a href="cart.php" class="btn-back-cart">
                <i class="fas fa-arrow-left"></i> Retour au panier
            </a>

            <div class="summary-trust">
                <span><i class="fas fa-shield-alt"></i> Paiement 100% sécurisé SSL</span>
                <span><i class="fas fa-undo"></i> Garantie remboursement 14 jours</span>
                <span><i class="fas fa-infinity"></i> Livraison premium</span>
                <span><i class="fas fa-headset"></i> Service client 24/7</span>
            </div>
        </div>

    </div>
    </form>

<?php } ?>

</div>

<script src="../assets/js/checkout.js"></script>

<?php include __DIR__ . '/../partials/footer.php'; ?>

<script src="../assets/js/main.js"></script>
<script src="../assets/js/motion-bg.js"></script>

</body>
</html>
