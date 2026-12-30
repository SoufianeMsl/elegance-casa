<?php
session_start();
require '../CNX/db.php';
require '../helpers/security.php';
$erreur = $_GET['erreur'] ?? '';
$success = $_GET['success'] ?? '';
if(isset($_POST['connexion'])){
    if(!verify_csrf_token()) { header("Location: login.php?erreur=Token de sécurité invalide."); exit(); }
    if(!check_rate_limit('login')) { header("Location: login.php?erreur=Trop de tentatives. Réessayez dans 15 minutes."); exit(); }
    $email = $_POST['email'];
    $password = $_POST['password'];
    $requete = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $requete->execute([$email]);
    $user = $requete->fetch(PDO::FETCH_ASSOC);
    if($user && password_verify($password, $user['password'])){
        if(strlen($user['password']) === 32) {
            $pdo->prepare("UPDATE users SET password = ? WHERE id = ?")->execute([password_hash($password, PASSWORD_DEFAULT), $user['id']]);
        }
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nom'] = $user['nom'];
        $_SESSION['role'] = $user['role'];
        session_regenerate_id(true);
        if($user['role'] == 'admin'){
            header("Location: ../admin/dashboard.php");
        }else{
            header("Location: ../produits/list.php");
        }
        exit();
    }else{
        header("Location: login.php?erreur=Email ou mot de passe incorrect");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="fr" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Elegance Casa</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/auth.css" rel="stylesheet">
</head>

<body>

<div class="auth-theme-toggle" onclick="toggleTheme()"><i class="fas fa-sun"></i></div>

<div class="auth-layout">

    <div class="auth-left">
        <div class="auth-brand">
            <img src="../assets/images/logo.png" alt="Elegance Casa">
            <h2>L'élégance vous attend</h2>
            <p>Connectez-vous pour accéder à votre collection de parfums et suivre vos commandes.</p>
        </div>
        <div class="auth-features">
            <div class="auth-feature">
                <div class="auth-feature-icon blue"><i class="fas fa-spray-can"></i></div>
                <span>20+ parfums de luxe disponibles</span>
            </div>
            <div class="auth-feature">
                <div class="auth-feature-icon green"><i class="fas fa-truck-fast"></i></div>
                <span>Livraison rapide partout au Maroc</span>
            </div>
            <div class="auth-feature">
                <div class="auth-feature-icon purple"><i class="fas fa-shield-halved"></i></div>
                <span>Paiement sécurisé 100% garanti</span>
            </div>
        </div>
    </div>

    <div class="auth-right">
        <div class="auth-form-container">

            <div class="auth-form-header">
                <h1>Bon retour !</h1>
                <p>Connectez-vous pour accéder à votre compte. Pas encore de compte ? <a href="register.php">Créer un compte</a></p>
            </div>

            <?php if(!empty($success)){ ?>
                <div class="auth-success">
                    <i class="fas fa-circle-check"></i>
                    <?= $success ?>
                </div>
            <?php } ?>

            <?php if(!empty($erreur)){ ?>
                <div class="auth-error">
                    <i class="fas fa-circle-exclamation"></i>
                    <?= $erreur ?>
                </div>
            <?php } ?>

            <form method="POST" class="auth-form">
                <?= csrf_field() ?>

                <div class="auth-input-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="votre@email.com" required>
                    <i class="fas fa-envelope auth-input-icon"></i>
                </div>

                <div class="auth-input-group">
                    <label>Mot de passe</label>
                    <input type="password" name="password" id="password" placeholder="Votre mot de passe" required>
                    <i class="fas fa-eye auth-input-icon" onclick="togglePassword()"></i>
                </div>

                <div class="auth-options">
                    <label class="auth-remember">
                        <input type="checkbox">
                        <span>Se souvenir de moi</span>
                    </label>
                    <a href="#" class="auth-forgot">Mot de passe oublié ?</a>
                </div>

                <button type="submit" name="connexion" class="auth-submit">
                    Se connecter
                </button>

            </form>

            <div class="auth-footer">
                <p>Pas encore de compte ? <a href="register.php">Créer un compte</a></p>
            </div>

        </div>
    </div>

</div>

<script src="../assets/js/auth.js"></script>

</body>
</html>