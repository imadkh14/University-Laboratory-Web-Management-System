# LabApp

Application de gestion de laboratoire développée en PHP avec architecture MVC.

## 📋 Prérequis

- PHP 7.4 ou supérieur
- MySQL 5.7 ou supérieur
- Composer (gestionnaire de dépendances)
- Serveur web (Apache/Nginx) ou PHP built-in server

## 🚀 Installation

### 1. Cloner le projet

```bash
git clone https://github.com/VOTRE_USERNAME/LabApp.git
cd LabApp
```

### 2. Installer les dépendances

```bash
composer install
```

### 3. Configuration de la base de données

1. Copiez le fichier de configuration exemple :

   ```bash
   cp config/config.example.php config/config.php
   ```

2. Modifiez `config/config.php` avec vos identifiants de base de données :

   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'votre_base_de_donnees');
   define('DB_USER', 'votre_utilisateur');
   define('DB_PASS', 'votre_mot_de_passe');
   ```

3. Créez la base de données (si elle n'existe pas déjà)
   ```sql
   CREATE DATABASE votre_base_de_donnees CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

### 4. Lancer l'application

**Option 1: Serveur PHP intégré**

```bash
php -S localhost:8000 -t public
```

**Option 2: Avec XAMPP/WAMP**

- Placez le projet dans le dossier `htdocs` ou `www`
- Accédez à `http://localhost/LabApp/public`

## 📁 Structure du projet

```
LabApp/
├── App/
│   ├── controllers/     # Contrôleurs de l'application
│   ├── models/          # Modèles de données
│   ├── views/           # Vues et templates
│   └── services/        # Services métier
├── config/
│   ├── config.php       # Configuration (non versionné)
│   ├── config.example.php # Template de configuration
│   └── database.php     # Configuration base de données
├── public/
│   ├── index.php        # Point d'entrée
│   └── assets/          # Fichiers statiques (CSS, JS, images)
├── src/
│   └── Router.php       # Système de routage
├── vendor/              # Dépendances Composer
├── .gitignore
├── composer.json
└── README.md
```

## 🔒 Sécurité

⚠️ **IMPORTANT** : Ne jamais pousser le fichier `config/config.php` sur GitHub car il contient des informations sensibles.

Les fichiers suivants sont exclus du versioning :

- `config/config.php`
- `.env` et `.env.local`
- `vendor/`
- `public/assets/uploads/`
- `public/assets/backups/`

## 🛠️ Fonctionnalités

- Gestion des actualités
- Gestion des événements
- Gestion des équipements et réservations
- Gestion des projets
- Gestion des publications
- Gestion des membres et équipes
- Système de notifications
- Dashboard administrateur
- Génération de rapports PDF

## 📚 Technologies utilisées

- **Backend**: PHP (Architecture MVC)
- **Base de données**: MySQL
- **Frontend**: HTML, CSS, JavaScript
- **PDF**: DomPDF
- **Dépendances**: Composer

## 👥 Contribution

Les contributions sont les bienvenues ! N'hésitez pas à ouvrir une issue ou une pull request.

## 📝 Licence

Ce projet est sous licence [MIT](LICENSE).

## 📧 Contact

Pour toute question, contactez [votre-email@exemple.com]

---

**Développé avec ❤️ pour la gestion de laboratoire**
