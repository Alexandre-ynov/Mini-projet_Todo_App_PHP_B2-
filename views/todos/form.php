<?php require_once __DIR__ . '/../partials/header.php'; ?>

<div class="form-container">
    <div class="form-header">
        <h2>
            <i class="fas <?php echo $action === 'create' ? 'fa-plus-circle' : 'fa-edit'; ?>"></i>
            <?php echo $action === 'create' ? 'Créer une nouvelle tâche' : 'Modifier la tâche'; ?>
        </h2>
        <a href="<?php echo BASE_URL; ?>" class="btn btn-outline btn-sm">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
    </div>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <?php 
            echo htmlspecialchars($_SESSION['error']); 
            unset($_SESSION['error']);
            ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo BASE_URL; ?>?action=<?php echo $action === 'create' ? 'store' : 'update&id=' . $todo['id']; ?>" class="todo-form">
        <div class="form-group">
            <label for="title">
                <i class="fas fa-heading"></i> Titre de la tâche <span class="required">*</span>
            </label>
            <input 
                type="text" 
                id="title" 
                name="title" 
                class="form-control" 
                placeholder="Entrez le titre de la tâche"
                value="<?php echo $todo ? htmlspecialchars($todo['title']) : ''; ?>"
                required
                autofocus
            >
        </div>

        <div class="form-group">
            <label for="description">
                <i class="fas fa-align-left"></i> Description
            </label>
            <textarea 
                id="description" 
                name="description" 
                class="form-control" 
                rows="5"
                placeholder="Ajoutez une description (optionnel)"
            ><?php echo $todo ? htmlspecialchars($todo['description']) : ''; ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                <i class="fas <?php echo $action === 'create' ? 'fa-plus' : 'fa-save'; ?>"></i>
                <?php echo $action === 'create' ? 'Créer la tâche' : 'Enregistrer les modifications'; ?>
            </button>
            <a href="<?php echo BASE_URL; ?>" class="btn btn-outline">
                <i class="fas fa-times"></i> Annuler
            </a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
