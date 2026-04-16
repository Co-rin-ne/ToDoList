# ✅ ToDoList PHP OO

Application de gestion de tâches développée en **PHP orienté objet** avec PDO et MySQL.

## Fonctionnalités

- Lister toutes les tâches
- Ajouter une tâche
- Modifier une tâche
- Supprimer une tâche

## Stack technique

| Technologie | Rôle |
|-------------|------|
| PHP 8.3 | Langage backend |
| PDO | Accès à la base de données |
| MySQL | Base de données |
| MAMP | Serveur local |
| HTML/CSS | Affichage |

## Architecture OO

```
config.php          → Constantes de configuration BDD
Database.php        → Connexion PDO (Pattern Singleton)
Task.php            → Entité Tâche (getters / setters)
TaskRepository.php  → Requêtes SQL (findAll, findById, create, update, delete)
index.php           → Affichage et traitement des actions
style.css           → Styles CSS
```

### Pourquoi ce découpage ?

| Fichier | Responsabilité |
|---------|----------------|
| `Database.php` | Une seule connexion PDO partagée dans toute l'app (Singleton) |
| `Task.php` | Représente une tâche comme un objet avec ses propriétés |
| `TaskRepository.php` | Centralise toutes les requêtes SQL — aucun SQL dans les vues |
| `index.php` | Affiche les données, ne contient aucune logique SQL |

## Prérequis

- PHP 8.0+
- MAMP (ou WAMP / XAMPP)
- MySQL

## Installation

### 1. Cloner ou copier le projet

```bash
cp -r ToDoList2/ /Applications/MAMP/htdocs/ToDoList2
```

### 2. Créer la base de données

Ouvre **phpMyAdmin** (`http://localhost:8888/phpMyAdmin`) et exécute :

```sql
CREATE DATABASE mvc_db;

USE mvc_db;

CREATE TABLE articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    description VARCHAR(255) NOT NULL
);
```

### 3. Configurer la connexion

Ouvre `config.php` et adapte si besoin :

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'mvc_db');
define('DB_USER', 'root');
define('DB_PASS', 'root');
define('DB_CHARSET', 'utf8mb4');
```

> Avec MAMP le port MySQL par défaut est **8889** — si besoin change `DB_HOST` en `127.0.0.1:8889`.

### 4. Lancer l'application

Démarre MAMP puis ouvre :

```
http://localhost:8888/ToDoList2/
```

## Utilisation

- **Ajouter** : remplis le champ texte et clique sur "Ajouter"
- **Modifier** : clique sur ✏️ Modifier, le formulaire se pré-remplit, valide avec "Modifier"
- **Supprimer** : clique sur 🗑️ Supprimer, confirme la suppression

## Auteur

**Corinne Hurtaux** — BTS SIO SLAM — EPSI Lille
