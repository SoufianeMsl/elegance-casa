<?php
session_start();
require 'CNX/db.php';
require 'helpers/security.php';

$message = "";

if(isset($_POST['envoyer'])){
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $sujet = $_POST['sujet'];
    $contenu = trim($_POST['message']);

    if(!empty($_SESSION['last_contact_time']) && (time() - $_SESSION['last_contact_time']) < 30){
        $message = "Veuillez patienter 30 secondes avant d'envoyer un autre message.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO messages (nom, email, sujet, contenu) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nom, $email, $sujet, $contenu]);
        $_SESSION['last_contact_time'] = time();
        $message = "Votre message a été envoyé avec succès.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Elegance Casa</title>
    <meta name="description" content="Contactez Elegance Casa pour toute question sur nos parfums de luxe. Conseils personnalisés et service client dédié.">
    <meta property="og:title" content="Contact - Elegance Casa">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/navbar.css" rel="stylesheet">
    <link href="assets/css/contact.css" rel="stylesheet">
    <link href="assets/css/motion-bg.css" rel="stylesheet">
</head>

<body>

<?php $base_path = ''; $active_page = 'contact'; include __DIR__ . '/partials/navbar.php'; ?>

<div class="container">

    <section class="hero" style="min-height:40vh;">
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
        <div class="contact-hero">
            <h1>Contactez-nous</h1>
            <p>Une question sur nos parfums ? Besoin d'un conseil personnalisé ? Notre équipe est à votre disposition.</p>
            <div class="section-divider"></div>
        </div>
    </section>

    <?php if(!empty($message)){ ?>
        <div class="success-msg">
            <i class="fas fa-check-circle"></i> <?= $message ?>
        </div>
    <?php } ?>

    <div class="contact-layout">

        <div class="contact-form-card">
            <h2 class="form-title"><i class="fas fa-paper-plane"></i> Envoyez-nous un message</h2>

            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label>Nom complet</label>
                        <input type="text" name="nom" placeholder="Votre nom" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" placeholder="votre@email.com" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Sujet</label>
                    <select name="sujet" required>
                        <option value="">Choisir un sujet</option>
                        <option value="question">Question sur un parfum</option>
                        <option value="conseil">Demande de conseil</option>
                        <option value="commande">Suivi de commande</option>
                        <option value="partenariat">Partenariat</option>
                        <option value="autre">Autre</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Message</label>
                    <textarea name="message" rows="5" placeholder="Décrivez votre message..." required></textarea>
                </div>

                <button type="submit" name="envoyer" class="btn-send">
                    <i class="fas fa-paper-plane"></i> Envoyer le message
                </button>
            </form>
        </div>

        <div class="contact-sidebar">

            <div class="info-card tilt-3d">
                <h3><i class="fas fa-info-circle"></i> Nos coordonnées</h3>
                <div class="info-list">
                    <div class="info-item">
                        <div class="info-icon"><i class="fas fa-envelope"></i></div>
                        <div class="info-content">
                            <div class="info-label">Email</div>
                            <div class="info-value">contact@elegancecasa.com</div>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon"><i class="fas fa-phone"></i></div>
                        <div class="info-content">
                            <div class="info-label">Téléphone</div>
                            <div class="info-value">+212 684-686298</div>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="info-content">
                            <div class="info-label">Adresse</div>
                            <div class="info-value">Casablanca, Maroc</div>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon"><i class="fas fa-clock"></i></div>
                        <div class="info-content">
                            <div class="info-label">Horaires</div>
                            <div class="info-value">Lun - Sam, 10h - 20h</div>
                        </div>
                    </div>
                </div>

                <div class="social-links">
                    <a href="https://www.facebook.com/share/1JRZxS6eXP/" class="social-link" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://www.instagram.com/elegence.casa/" class="social-link" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="https://www.tiktok.com/@elegancecasa?lang=fr" class="social-link" target="_blank"><i class="fab fa-tiktok"></i></a>
                </div>
            </div>

            <div class="info-card tilt-3d">
                <h3><i class="fas fa-question-circle"></i> Questions fréquentes</h3>
                <div class="faq-item">
                    <h4>Comment choisir un parfum en ligne ?</h4>
                    <p>Utilisez nos filtres par famille olfactive ou contactez nos experts pour un conseil personnalisé.</p>
                </div>
                <div class="faq-item">
                    <h4>Proposez-vous des coffrets cadeaux ?</h4>
                    <p>Oui, nous proposons une gamme complète de coffrets dans des écrins de luxe, parfaits pour offrir.</p>
                </div>
                <div class="faq-item">
                    <h4>Quel est le délai de livraison ?</h4>
                    <p>Livraison sous 24 à 48h partout au Maroc. Livraison offerte dès 500 DH d'achat.</p>
                </div>
            </div>

        </div>

    </div>

</div>

<?php include __DIR__ . '/partials/footer.php'; ?>

<script src="assets/js/main.js"></script>
<script src="assets/js/motion-bg.js"></script>

</body>
</html>
