# Todo App PHP - MVC

Application de gestion de tâches (Todo List) développée en PHP avec architecture MVC et connexion MySQL via PDO.

## 🎯 Fonctionnalités

- ✅ **CRUD complet** : Créer, Lire, Mettre à jour, Supprimer des tâches
- ✅ **Marquer comme fait/non fait** : Basculer l'état d'une tâche
- ✅ **Architecture MVC** : Séparation claire des responsabilités
- ✅ **PDO & Requêtes préparées** : Sécurité contre les injections SQL
- ✅ **Échappement des données** : Protection XSS
- ✅ **Interface moderne** : Design responsive avec CSS moderne
- ✅ **Statistiques** : Affichage du nombre de tâches (totales, complétées, en cours)

## 📁 Structure du projet

```
Mini-projet_Todo_App_PHP_B2-/
├── config/
│   ├── config.php          # Configuration de l'application
│   └── Database.php        # Classe de connexion PDO
├── controllers/
│   └── TodoController.php  # Contrôleur principal
├── models/
│   └── TodoModel.php       # Modèle de données (CRUD)
├── views/
│   ├── partials/
│   │   ├── header.php      # En-tête HTML
│   │   └── footer.php      # Pied de page HTML
│   └── todos/
│       ├── index.php       # Liste des tâches
│       └── form.php        # Formulaire ajout/modification
├── public/
│   ├── index.php           # Point d'entrée (routeur)
│   └── css/
│       └── style.css       # Styles CSS
└── database.sql            # Script de création de la BDD
```

## 🚀 Installation

### Prérequis

- PHP 7.4 ou supérieur
- MySQL 5.7 ou supérieur
- Serveur web (Apache, Nginx) ou PHP built-in server

### Étapes d'installation

1. **Cloner ou télécharger le projet**

2. **Créer la base de données**
   
   **Via phpMyAdmin (XAMPP/WAMP/MAMP)** - Méthode recommandée :
   - Ouvrir phpMyAdmin : `http://localhost/phpmyadmin`
   - Créer une nouvelle base de données nommée `todo_app`
   - Sélectionner la base, aller dans l'onglet "SQL"
   - Copier-coller le contenu du fichier `database.sql` et exécuter
   
   **Via ligne de commande (Linux/Mac)** :
   ```bash
   mysql -u root -p < database.sql
   ```

3. **Configurer la connexion à la base de données**
   
   Ouvrir `config/config.php` et modifier si nécessaire :
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'todo_app');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```

4. **Adapter l'URL de base**
   
   Dans `config/config.php`, ajuster la constante `BASE_URL` selon votre configuration :
   ```php
   // Pour WAMP (si projet copié dans C:\wamp64\www\todo-app\)
   define('BASE_URL', '/todo-app/public/');
   
   // Pour XAMPP (si projet dans C:\xampp\htdocs\todo-app\)
   define('BASE_URL', '/todo-app/public/');
   
   // Pour serveur PHP intégré
   define('BASE_URL', '/');
   ```

5. **Démarrer l'application**

   **Option 1 : WAMP (Windows) - Recommandé** ✅
   - Copier le projet dans `C:\wamp64\www\todo-app\`
   - Démarrer tous les services WAMP (icône verte)
   - Accéder à : `http://localhost/todo-app/public/`

   **Option 2 : XAMPP**
   - Copier le projet dans `C:\xampp\htdocs\todo-app\`
   - Démarrer Apache et MySQL depuis le panneau XAMPP
   - Accéder à : `http://localhost/todo-app/public/`

   **Option 3 : Serveur PHP intégré** (nécessite l'extension PDO MySQL)
   ```bash
   cd public
   php -S localhost:8000
   ```
   Puis accéder à : `http://localhost:8000`

## 📖 Utilisation

### Afficher la liste des tâches
- Accéder à la page d'accueil
- Voir toutes les tâches avec leurs statistiques

### Créer une tâche
1. Cliquer sur "Nouvelle tâche"
2. Remplir le formulaire (titre obligatoire)
3. Cliquer sur "Créer la tâche"

### Modifier une tâche
1. Cliquer sur l'icône de modification (crayon)
2. Modifier les informations
3. Cliquer sur "Enregistrer les modifications"

### Marquer comme fait/non fait
- Cliquer sur l'icône de cercle à gauche de la tâche

### Supprimer une tâche
- Cliquer sur l'icône de suppression (poubelle)
- Confirmer la suppression

## 🔒 Sécurité

✅ **Requêtes préparées (PDO)** : Protection contre les injections SQL
✅ **Échappement des données** : Utilisation de `htmlspecialchars()` pour prévenir les attaques XSS
✅ **Validation des données** : Vérification côté serveur
✅ **Sessions** : Gestion sécurisée des messages flash

## 🎨 Fonctionnalités techniques

### Architecture MVC respectée
- **Model** : Toutes les requêtes SQL sont dans `TodoModel.php`
- **View** : Templates HTML séparés dans le dossier `views/`
- **Controller** : Logique métier dans `TodoController.php`

### Base de données
- Table `todos` avec les champs :
  - `id` : Identifiant unique (AUTO_INCREMENT)
  - `title` : Titre de la tâche (VARCHAR 255)
  - `description` : Description détaillée (TEXT)
  - `is_completed` : Statut (BOOLEAN)
  - `created_at` : Date de création (TIMESTAMP)
  - `updated_at` : Date de modification (TIMESTAMP)

### Opérations CRUD
- **Create** : `TodoModel::create()`
- **Read** : `TodoModel::getAll()`, `TodoModel::getById()`
- **Update** : `TodoModel::update()`, `TodoModel::toggleComplete()`
- **Delete** : `TodoModel::delete()`

## 📝 Notes

- Les données de test sont insérées automatiquement lors de l'exécution du script SQL
- Le charset UTF-8 est utilisé pour supporter les caractères accentués
- L'application est responsive (s'adapte aux mobiles et tablettes)

## 👨‍💻 Auteur

Projet réalisé dans le cadre du module PHP à YNOV

## 📄 Licence

Projet éducatif - Libre d'utilisation
