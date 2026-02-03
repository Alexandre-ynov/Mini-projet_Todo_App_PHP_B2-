<?php
/**
 * Point d'entrée de l'application
 * Gère le routage et les actions
 */

// Démarrage de la session
session_start();

// Chargement de la configuration
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/Database.php';

// Chargement des models
require_once __DIR__ . '/../models/TodoModel.php';

// Chargement des controllers
require_once __DIR__ . '/../controllers/TodoController.php';

// Connexion à la base de données
$database = new Database();
$db = $database->getConnection();

// Vérification de la connexion
if (!$db) {
    die("Erreur : Impossible de se connecter à la base de données. Veuillez vérifier votre configuration.");
}

// Initialisation du model et du controller
$todoModel = new TodoModel($db);
$todoController = new TodoController($todoModel);

// Récupération de l'action depuis l'URL
$action = $_GET['action'] ?? 'index';
$id = $_GET['id'] ?? null;

// Routage
try {
    switch ($action) {
        case 'index':
            $todoController->index();
            break;

        case 'create':
            $todoController->create();
            break;

        case 'store':
            $todoController->store();
            break;

        case 'edit':
            if ($id) {
                $todoController->edit($id);
            } else {
                $_SESSION['error'] = 'ID de tâche manquant';
                header('Location: ' . BASE_URL);
                exit;
            }
            break;

        case 'update':
            if ($id) {
                $todoController->update($id);
            } else {
                $_SESSION['error'] = 'ID de tâche manquant';
                header('Location: ' . BASE_URL);
                exit;
            }
            break;

        case 'delete':
            if ($id) {
                $todoController->delete($id);
            } else {
                $_SESSION['error'] = 'ID de tâche manquant';
                header('Location: ' . BASE_URL);
                exit;
            }
            break;

        case 'toggle':
            if ($id) {
                $todoController->toggle($id);
            } else {
                $_SESSION['error'] = 'ID de tâche manquant';
                header('Location: ' . BASE_URL);
                exit;
            }
            break;

        default:
            $_SESSION['error'] = 'Action non reconnue';
            header('Location: ' . BASE_URL);
            exit;
    }
} catch (Exception $e) {
    $_SESSION['error'] = 'Une erreur est survenue : ' . $e->getMessage();
    header('Location: ' . BASE_URL);
    exit;
}
