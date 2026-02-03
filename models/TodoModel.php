<?php
/**
 * Model Todo
 * Gère toutes les opérations CRUD sur la table todos
 * Respecte le principe MVC : le SQL est uniquement dans le Model
 */

class TodoModel {
    private $conn;
    private $table = 'todos';

    /**
     * Constructeur
     * @param PDO $db Connexion à la base de données
     */
    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Récupère toutes les tâches
     * @return array Liste de toutes les tâches
     */
    public function getAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY created_at DESC";
        
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            echo "Erreur : " . $e->getMessage();
            return [];
        }
    }

    /**
     * Récupère une tâche par son ID
     * @param int $id ID de la tâche
     * @return array|false Tâche trouvée ou false
     */
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
        
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch();
        } catch (PDOException $e) {
            echo "Erreur : " . $e->getMessage();
            return false;
        }
    }

    /**
     * Crée une nouvelle tâche
     * @param string $title Titre de la tâche
     * @param string $description Description de la tâche
     * @return bool True si succès, false sinon
     */
    public function create($title, $description = '') {
        $query = "INSERT INTO " . $this->table . " (title, description) VALUES (:title, :description)";
        
        try {
            $stmt = $this->conn->prepare($query);
            
            // Nettoyage et validation des données
            $title = htmlspecialchars(strip_tags($title));
            $description = htmlspecialchars(strip_tags($description));
            
            $stmt->bindParam(':title', $title);
            $stmt->bindParam(':description', $description);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            echo "Erreur : " . $e->getMessage();
            return false;
        }
    }

    /**
     * Met à jour une tâche existante
     * @param int $id ID de la tâche
     * @param string $title Nouveau titre
     * @param string $description Nouvelle description
     * @return bool True si succès, false sinon
     */
    public function update($id, $title, $description = '') {
        $query = "UPDATE " . $this->table . " 
                  SET title = :title, description = :description 
                  WHERE id = :id";
        
        try {
            $stmt = $this->conn->prepare($query);
            
            // Nettoyage et validation des données
            $title = htmlspecialchars(strip_tags($title));
            $description = htmlspecialchars(strip_tags($description));
            
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':title', $title);
            $stmt->bindParam(':description', $description);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            echo "Erreur : " . $e->getMessage();
            return false;
        }
    }

    /**
     * Supprime une tâche
     * @param int $id ID de la tâche à supprimer
     * @return bool True si succès, false sinon
     */
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            echo "Erreur : " . $e->getMessage();
            return false;
        }
    }

    /**
     * Bascule l'état d'une tâche (faite/non faite)
     * @param int $id ID de la tâche
     * @return bool True si succès, false sinon
     */
    public function toggleComplete($id) {
        $query = "UPDATE " . $this->table . " 
                  SET is_completed = NOT is_completed 
                  WHERE id = :id";
        
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            echo "Erreur : " . $e->getMessage();
            return false;
        }
    }

    /**
     * Compte le nombre total de tâches
     * @return int Nombre de tâches
     */
    public function count() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table;
        
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $result = $stmt->fetch();
            return $result['total'];
        } catch (PDOException $e) {
            echo "Erreur : " . $e->getMessage();
            return 0;
        }
    }

    /**
     * Compte le nombre de tâches complétées
     * @return int Nombre de tâches complétées
     */
    public function countCompleted() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table . " WHERE is_completed = 1";
        
        try {
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $result = $stmt->fetch();
            return $result['total'];
        } catch (PDOException $e) {
            echo "Erreur : " . $e->getMessage();
            return 0;
        }
    }
}
