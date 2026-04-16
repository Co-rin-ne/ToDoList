<?php
/**
 * Page d'accueil - Liste des tâches
 * Gère l'affichage, l'ajout, la modification et la suppression
 * La logique SQL est entièrement déléguée au TaskRepository
 */

require_once 'config.php';
require_once 'Database.php';
require_once 'Taches.php';
require_once 'TachesRepo.php';

// Instanciation du repository : point d'entrée unique pour toutes les requêtes
$repository = new TaskRepository();

// --- SUPPRESSION ---
// Déclenché par un lien "Supprimer" avec ?action=delete&id=X
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $repository->delete((int)$_GET['id']); // Cast en int pour sécuriser l'id
    header('Location: index.php');         // Redirige pour éviter la resoumission
    exit;
}

// --- MODIFICATION (récupération pour pré-remplir le formulaire) ---
// Déclenché par ?action=edit&id=X : on charge la tâche à modifier
$taskToEdit = null;
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $taskToEdit = $repository->findById((int)$_GET['id']); // Charge la tâche existante
}

// --- TRAITEMENT DU FORMULAIRE (ajout ou modification) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Nettoyage de la saisie utilisateur : supprime les espaces inutiles
    $description = trim($_POST['description'] ?? '');

    if ($description !== '') {
        if (isset($_POST['id']) && $_POST['id'] !== '') {
            // Un id caché est présent : c'est une modification
            $repository->update((int)$_POST['id'], $description);
        } else {
            // Pas d'id : c'est un ajout
            $repository->create($description);
        }
    }

    header('Location: index.php'); // Redirige après traitement pour éviter la resoumission
    exit;
}

// --- AFFICHAGE ---
// Récupère toutes les tâches après traitement des actions
$taches = $repository->findAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des tâches</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1 style="text-align: center;">Ma To-Do List</h1>
        </header>

        <main>
            <!-- FORMULAIRE D'AJOUT / MODIFICATION -->
            <!-- Si $taskToEdit est défini, le formulaire est en mode édition -->
            <form method="POST" action="index.php">

                <?php if ($taskToEdit): ?>
                    <!-- Champ caché : transmet l'id lors d'une modification -->
                    <input type="hidden" name="id" value="<?= $taskToEdit['id']; ?>">
                <?php endif; ?>

                <input
                    type="text"
                    name="description"
                    placeholder="Nouvelle tâche..."
                    <!-- Pré-remplit le champ si on est en mode édition -->
                    <?= $taskToEdit ? htmlspecialchars($taskToEdit['description']) : ''; ?>

                <!-- Le bouton change de libellé selon le mode -->
                <button type="submit">
                    <?= $taskToEdit ? 'Modifier' : 'Ajouter'; ?>
                </button>

                <?php if ($taskToEdit): ?>
                    <!-- Annuler la modification et revenir à la liste -->
                    <a href="index.php">Annuler</a>
                <?php endif; ?>
            </form>

            <h2>Mes tâches</h2>

            <!-- LISTE DES TÂCHES -->
            <div class="tasks-list">
                <?php foreach ($taches as $tache): ?>
                    <div class="task-item">
                        <div class="task-content">
                            <!-- htmlspecialchars protège contre les failles XSS -->
                            <p><?= htmlspecialchars($tache['description']); ?></p>
                        </div>
                        <div class="task-actions">
                            <!-- Lien de modification : charge la tâche dans le formulaire -->
                            <a href="index.php?action=edit&id=<?php echo $tache['id']; ?>">✏️ Modifier</a>

                            <!-- Lien de suppression avec confirmation JavaScript -->
                            <a href="index.php?action=delete&id=<?php echo $tache['id']; ?>"
                               onclick="return confirm('Supprimer cette tâche ?')">
                               🗑️ Supprimer
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>

                <?php if (empty($taches)): ?>
                    <p>Aucune tâche pour le moment.</p>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>