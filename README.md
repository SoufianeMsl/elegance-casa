# Elegance Casa — Parfumerie de Luxe

Site e-commerce de vente de parfums développé en **PHP** (PDO) et **MySQL**, avec un espace client et un espace d'administration.

## Fonctionnalités

- Catalogue de parfums par catégories, recherche et filtres
- Fiche produit détaillée avec wishlist (favoris)
- Panier et tunnel de commande (checkout)
- Inscription, connexion et gestion du compte client (profil, mot de passe, commandes)
- Espace admin : gestion des produits, catégories, commandes, utilisateurs et messages
- Design responsive (HTML / CSS / JavaScript)

## Prérequis

- XAMPP (Apache + MySQL + PHP 8+)
- phpMyAdmin

## Installation

1. Cloner le projet dans `C:\xampp\htdocs\elegance-casa` :
   ```bash
   git clone https://github.com/SoufianeMsl/elegance-casa.git
   ```
2. Démarrer **Apache** et **MySQL** dans XAMPP.
3. Créer la base via phpMyAdmin : importer le fichier `elegance_casa.sql` (base `elegance_casa`).
4. Vérifier les identifiants de connexion dans `CNX/db.php` (par défaut : `root` sans mot de passe).
5. Ouvrir `http://localhost/elegance-casa/`.

## Structure

```
├── account/        Espace client
├── admin/          Espace administration
├── assets/         CSS, JS, images
├── auth/           Connexion / inscription / déconnexion
├── cart/           Panier et commande
├── CNX/            Connexion base de données (PDO)
├── helpers/        Sécurité / utilitaires
├── partials/       Navbar et footer
├── produits/       Liste et détails des produits, wishlist
├── database.sql
└── elegance_casa.sql
```
