<?php if (!isset($base_path)) $base_path = ''; ?>
<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <img src="<?= $base_path ?>assets/images/logo.png" alt="Elegance Casa">
                <p>Parfumerie de luxe artisanalement conçue pour sublimer votre personnalité et éveiller vos sens.</p>
            </div>
            <div class="footer-col">
                <h4>Navigation</h4>
                <ul class="footer-links">
                    <li><a href="<?= $base_path ?>produits/list.php">Boutique</a></li>
                    <li><a href="<?= $base_path ?>about.php">À propos</a></li>
                    <li><a href="<?= $base_path ?>contact.php">Contact</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Contact</h4>
                <div class="footer-contact">
                    <span><i class="fas fa-envelope"></i> contact@elegancecasa.com</span>
                    <span><i class="fas fa-phone"></i> +212 684-686298</span>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; 2026 Elegance Casa. Tous droits réservés.</span>
        </div>
    </div>
</footer>