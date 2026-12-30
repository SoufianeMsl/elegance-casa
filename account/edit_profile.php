<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit();
}
require '../CNX/db.php';
require '../helpers/security.php';

$userId = $_SESSION['user_id'];

$requete = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$requete->execute([$userId]);
$user = $requete->fetch(PDO::FETCH_ASSOC);

$erreur = '';
$success = '';

if(isset($_POST['modifier'])){
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);

    if(empty($nom) || empty($prenom) || empty($email)){
        $erreur = "Tous les champs sont obligatoires.";
    }elseif($email == '' || $email[0] == '@'){
        $erreur = "Adresse email invalide.";
    }else{
        $requete = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $requete->execute([$email, $userId]);
        if($requete->fetch()){
            $erreur = "Cet email est déjà utilisé par un autre compte.";
        }else{
            $requete = $pdo->prepare("UPDATE users SET nom = ?, prenom = ?, email = ? WHERE id = ?");
            $requete->execute([$nom, $prenom, $email, $userId]);
            $_SESSION['nom'] = $prenom;
            header("Location: index.php?success=Profil+mis+à+jour+avec+succès");
            exit();
        }
    }
}

if(isset($_POST['changer_mdp'])){
    $ancien = $_POST['ancien_mdp'];
    $nouveau = $_POST['nouveau_mdp'];
    $confirmer = $_POST['confirmer_mdp'];

    if(empty($ancien) || empty($nouveau) || empty($confirmer)){
        $erreur = "Tous les champs sont obligatoires.";
    }elseif(!password_verify($ancien, $user['password'])){
        $erreur = "Le mot de passe actuel est incorrect.";
    }elseif(strlen($nouveau) < 6){
        $erreur = "Le nouveau mot de passe doit contenir au moins 6 caractères.";
    }elseif($nouveau !== $confirmer){
        $erreur = "Les mots de passe ne correspondent pas.";
    }else{
        $hash = password_hash($nouveau, PASSWORD_DEFAULT);
        $requete = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        $requete->execute([$hash, $userId]);
        header("Location: index.php?success=Mot+de+passe+modifié+avec+succès");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="fr" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier mon profil - Elegance Casa</title>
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

<div class="edit-layout">

    <a href="index.php" class="edit-back"><i class="fas fa-arrow-left"></i> Retour à mon compte</a>

    <?php if(!empty($erreur)){ ?>
        <div class="msg-error"><i class="fas fa-circle-exclamation"></i> <?= htmlspecialchars($erreur) ?></div>
    <?php } ?>

    <div class="edit-card">
        <h3><i class="fas fa-user-pen"></i> Informations personnelles</h3>
        <form method="POST">
            <?= csrf_field() ?>
            <div class="edit-row">
                <div class="edit-field">
                    <label>Nom</label>
                    <input type="text" name="nom" value="<?= htmlspecialchars($user['nom']) ?>" required>
                </div>
                <div class="edit-field">
                    <label>Prénom</label>
                    <input type="text" name="prenom" value="<?= htmlspecialchars($user['prenom']) ?>" required>
                </div>
            </div>
            <div class="edit-field">
                <label>Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
            </div>
            <button type="submit" name="modifier" class="edit-submit"><i class="fas fa-check"></i> Enregistrer</button>
            <a href="index.php" class="edit-cancel">Annuler</a>
        </form>
    </div>

    <div class="edit-card">
        <h3><i class="fas fa-lock"></i> Changer le mot de passe</h3>
        <form method="POST">
            <?= csrf_field() ?>
            <div class="edit-field password-toggle">
                <label>Mot de passe actuel</label>
                <input type="password" name="ancien_mdp" id="oldPwd" required>
                <i class="fas fa-eye toggle-eye" onclick="togglePwd('oldPwd')"></i>
            </div>
            <div class="edit-row">
                <div class="edit-field password-toggle">
                    <label>Nouveau mot de passe</label>
                    <input type="password" name="nouveau_mdp" id="newPwd" required minlength="6">
                    <i class="fas fa-eye toggle-eye" onclick="togglePwd('newPwd')"></i>
                </div>
                <div class="edit-field password-toggle">
                    <label>Confirmer</label>
                    <input type="password" name="confirmer_mdp" id="confirmPwd" required minlength="6">
                    <i class="fas fa-eye toggle-eye" onclick="togglePwd('confirmPwd')"></i>
                </div>
            </div>
            <button type="submit" name="changer_mdp" class="edit-submit"><i class="fas fa-key"></i> Modifier le mot de passe</button>
        </form>
    </div>

</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>

<script src="../assets/js/main.js"></script>
<script src="../assets/js/motion-bg.js"></script>
<script src="../assets/js/account.js"></script>
</body>
</html>