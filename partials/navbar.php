<?php
if (!isset($base_path)) $base_path = '';
if (!isset($active_page)) $active_page = '';

// Cart item count
$cart_count = 0;
if (isset($_SESSION['cart'])) {
    $cart_count = array_sum($_SESSION['cart']);
}
?>
<nav class="navbar">
    <div class="container">
        <a class="navbar-brand" href="<?= $base_path ?>produits/list.php">
            <img src="<?= $base_path ?>assets/images/logo.png" alt="Elegance Casa">
        </a>

        <div class="nav-center">
            <ul class="nav-links">
                <li><a href="<?= $base_path ?>produits/list.php" <?= $active_page === 'boutique' ? 'class="active"' : '' ?>>Boutique</a></li>
                <li><a href="<?= $base_path ?>about.php" <?= $active_page === 'about' ? 'class="active"' : '' ?>>À propos</a></li>
                <li><a href="<?= $base_path ?>contact.php" <?= $active_page === 'contact' ? 'class="active"' : '' ?>>Contact</a></li>
            </ul>
        </div>

        <div class="nav-right">
            <div class="nav-search">
                <input type="text" placeholder="Rechercher un parfum...">
                <button><i class="fas fa-search"></i></button>
            </div>
            <button class="theme-toggle" onclick="toggleTheme()"><i class="fas fa-sun"></i></button>
            <?php if(isset($_SESSION['user_id'])){ ?>
                <a href="<?= $base_path ?>cart/cart.php" class="nav-cart">
                    <i class="fas fa-shopping-cart"></i>
                    <?php if($cart_count > 0){ ?><span class="cart-badge"><?= $cart_count ?></span><?php } ?>
                </a>
                <div class="nav-account">
                    <button class="nav-account-btn">
                        <span class="avatar-icon"><i class="fas fa-user"></i></span>
                        <?= htmlspecialchars($_SESSION['nom'] ?? 'Mon compte') ?>
                        <i class="fas fa-chevron-down chevron-icon"></i>
                    </button>
                    <div class="dropdown-menu">
                        <?php if($_SESSION['role'] == 'admin'){ ?>
                            <a href="<?= $base_path ?>admin/dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                        <?php }else{ ?>
                            <a href="<?= $base_path ?>account/index.php"><i class="fas fa-user-circle"></i> Mon compte</a>
                        <?php } ?>
                        <a href="<?= $base_path ?>cart/cart.php"><i class="fas fa-shopping-cart"></i> Panier</a>
                        <hr>
                        <a href="<?= $base_path ?>auth/logout.php"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
                    </div>
                </div>
            <?php }else{ ?>
                <a href="<?= $base_path ?>auth/login.php" class="nav-login-btn">
                    <i class="fas fa-user"></i> Connexion
                </a>
            <?php } ?>
            <button class="nav-mobile-toggle" onclick="toggleMobileMenu()"><i class="fas fa-bars"></i></button>
        </div>
    </div>
</nav>