<?php
/**
 * Représente une tâche en tant qu'objet PHP
 */
class Task {
    // Propriétés privées : inaccessibles directement depuis l'extérieur
    private int $id;
    private string $description;

    // --- GETTERS : lisent la valeur d'une propriété ---

    /** Retourne l'identifiant de la tâche */
    public function getId(): int {
        return $this->id;
    }

    /** Retourne la description de la tâche */
    public function getDescription(): string {
        return $this->description;
    }

    // --- SETTERS : modifient la valeur d'une propriété ---

    /** Définit l'identifiant de la tâche */
    public function setId(int $id): void {
        $this->id = $id;
    }

    /** Définit la description de la tâche */
    public function setDescription(string $description): void {
        $this->description = $description;
    }
}