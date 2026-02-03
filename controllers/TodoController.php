<?php
/**
 * Controller Todo
 * Gère la logique métier et fait le lien entre le Model et les Views
 */

class TodoController {
    private $todoModel;

    /**
     * Constructeur
     * @param TodoModel $todoModel Instance du model Todo
     */
    public function __construct($todoModel) {
        $this->todoModel = $todoModel;
    }

    /**
     * Affiche la liste de toutes les tâches
     */
    public function index() {
        $todos = $this->todoModel->getAll();
        $totalTodos = $this->todoModel->count();
        $completedTodos = $this->todoModel->countCompleted();
        
        // Charge la vue
        require_once __DIR__ . '/../views/todos/index.php';
    }

    /**
     * Affiche le formulaire de création d'une tâche
     */
    public function create() {
        $todo = null;
        $action = 'create';
        
        // Charge la vue
        require_once __DIR__ . '/../views/todos/form.php';
    }

    /**
     * Enregistre une nouvelle tâche
     */
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = $_POST['title'] ?? '';
            $description = $_POST['description'] ?? '';

            // Validation
            if (empty(trim($title))) {
                $_SESSION['error'] = 'Le titre est obligatoire';
                header('Location: ' . BASE_URL . '?action=create');
                exit;
            }

            if ($this->todoModel->create($title, $description)) {
                $_SESSION['success'] = 'Tâche créée avec succès';
                header('Location: ' . BASE_URL);
                exit;
            } else {
                $_SESSION['error'] = 'Erreur lors de la création de la tâche';
                header('Location: ' . BASE_URL . '?action=create');
                exit;
            }
        }
    }

    /**
     * Affiche le formulaire d'édition d'une tâche
     * @param int $id ID de la tâche à éditer
     */
    public function edit($id) {
        $todo = $this->todoModel->getById($id);
        
        if (!$todo) {
            $_SESSION['error'] = 'Tâche non trouvée';
            header('Location: ' . BASE_URL);
            exit;
        }

        $action = 'edit';
        
        // Charge la vue
        require_once __DIR__ . '/../views/todos/form.php';
    }

    /**
     * Met à jour une tâche existante
     * @param int $id ID de la tâche à mettre à jour
     */
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = $_POST['title'] ?? '';
            $description = $_POST['description'] ?? '';

            // Validation
            if (empty(trim($title))) {
                $_SESSION['error'] = 'Le titre est obligatoire';
                header('Location: ' . BASE_URL . '?action=edit&id=' . $id);
                exit;
            }

            if ($this->todoModel->update($id, $title, $description)) {
                $_SESSION['success'] = 'Tâche mise à jour avec succès';
                header('Location: ' . BASE_URL);
                exit;
            } else {
                $_SESSION['error'] = 'Erreur lors de la mise à jour de la tâche';
                header('Location: ' . BASE_URL . '?action=edit&id=' . $id);
                exit;
            }
        }
    }

    /**
     * Supprime une tâche
     * @param int $id ID de la tâche à supprimer
     */
    public function delete($id) {
        if ($this->todoModel->delete($id)) {
            $_SESSION['success'] = 'Tâche supprimée avec succès';
        } else {
            $_SESSION['error'] = 'Erreur lors de la suppression de la tâche';
        }
        
        header('Location: ' . BASE_URL);
        exit;
    }

    /**
     * Bascule l'état d'une tâche (faite/non faite)
     * @param int $id ID de la tâche
     */
    public function toggle($id) {
        if ($this->todoModel->toggleComplete($id)) {
            $_SESSION['success'] = 'Statut de la tâche mis à jour';
        } else {
            $_SESSION['error'] = 'Erreur lors de la mise à jour du statut';
        }
        
        header('Location: ' . BASE_URL);
        exit;
    }
}
