-- Script de création de la base de données pour l'application Todo

-- Création de la base de données
CREATE DATABASE IF NOT EXISTS todo_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE todo_app;

-- Création de la table todos
CREATE TABLE IF NOT EXISTS todos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    is_completed BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertion de quelques données de test
INSERT INTO todos (title, description, is_completed) VALUES
('Apprendre PHP', 'Étudier les bases du PHP et la POO', FALSE),
('Créer une application MVC', 'Développer une Todo App avec architecture MVC', FALSE),
('Maîtriser PDO', 'Utiliser PDO pour les connexions MySQL sécurisées', TRUE);
