<?php
/**
 * Contient toutes les requêtes SQL liées aux tâches
 * Sépare la logique BDD de l'affichage (principe de responsabilité unique)
 */
class TaskRepository {
    private PDO $pdo;

    /**
     * Pas besoin de recréer une connexion, elle est partagée
     */
    public function __construct() {
        $this->pdo = Database::getInstance()->getPdo();
    }

    /**
     * Récupère toutes les tâches triées du plus récent au plus ancien
     */
    public function findAll(): array {
        $stmt = $this->pdo->query("SELECT * FROM articles ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    /**
     * Récupère une tâche par son identifiant
     * Utilise une requête préparée pour éviter les injections SQL
     */
    public function findById(int $id): array|false {
        $stmt = $this->pdo->prepare("SELECT * FROM articles WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /**
     * Ajoute une nouvelle tâche en base de données
     * Utilise une requête préparée : la description vient de l'utilisateur
     */
    public function create(string $description): void {
        $stmt = $this->pdo->prepare("INSERT INTO articles (description) VALUES (:description)");
        $stmt->execute([':description' => $description]);
    }

    /**
     * Met à jour la description d'une tâche existante
     * On identifie la tâche par son id, on modifie sa description
     */
    public function update(int $id, string $description): void {
        $stmt = $this->pdo->prepare("UPDATE articles SET description = :description WHERE id = :id");
        $stmt->execute([
            ':description' => $description,
            ':id'          => $id,
        ]);
    }

    /**
     * Supprime une tâche par son identifiant
     */
    public function delete(int $id): void {
        $stmt = $this->pdo->prepare("DELETE FROM articles WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }
}