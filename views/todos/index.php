<?php require_once __DIR__ . '/../partials/header.php'; ?>

<?php
// Affichage des messages flash
if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i>
        <?php 
        echo htmlspecialchars($_SESSION['success']); 
        unset($_SESSION['success']);
        ?>
    </div>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i>
        <?php 
        echo htmlspecialchars($_SESSION['error']); 
        unset($_SESSION['error']);
        ?>
    </div>
<?php endif; ?>

<!-- Statistiques -->
<div class="stats-container">
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-tasks"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $totalTodos; ?></h3>
            <p>Tâches totales</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon completed">
            <i class="fas fa-check-double"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $completedTodos; ?></h3>
            <p>Tâches complétées</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon pending">
            <i class="fas fa-clock"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $totalTodos - $completedTodos; ?></h3>
            <p>Tâches en cours</p>
        </div>
    </div>
</div>

<!-- Liste des tâches -->
<div class="todos-header">
    <h2><i class="fas fa-list"></i> Liste des tâches</h2>
</div>

<?php if (empty($todos)): ?>
    <div class="empty-state">
        <i class="fas fa-inbox"></i>
        <h3>Aucune tâche pour le moment</h3>
        <p>Commencez par créer votre première tâche !</p>
        <a href="<?php echo BASE_URL; ?>?action=create" class="btn btn-primary">
            <i class="fas fa-plus"></i> Créer une tâche
        </a>
    </div>
<?php else: ?>
    <div class="todos-list">
        <?php foreach ($todos as $todo): ?>
            <div class="todo-card <?php echo $todo['is_completed'] ? 'completed' : ''; ?>">
                <div class="todo-content">
                    <div class="todo-checkbox">
                        <a href="<?php echo BASE_URL; ?>?action=toggle&id=<?php echo $todo['id']; ?>" 
                           class="checkbox-link" 
                           title="<?php echo $todo['is_completed'] ? 'Marquer comme non faite' : 'Marquer comme faite'; ?>">
                            <i class="<?php echo $todo['is_completed'] ? 'fas fa-check-circle' : 'far fa-circle'; ?>"></i>
                        </a>
                    </div>
                    <div class="todo-info">
                        <h3 class="todo-title"><?php echo htmlspecialchars($todo['title']); ?></h3>
                        <?php if (!empty($todo['description'])): ?>
                            <p class="todo-description"><?php echo nl2br(htmlspecialchars($todo['description'])); ?></p>
                        <?php endif; ?>
                        <div class="todo-meta">
                            <span class="todo-date">
                                <i class="far fa-calendar"></i>
                                <?php echo date('d/m/Y à H:i', strtotime($todo['created_at'])); ?>
                            </span>
                            <?php if ($todo['is_completed']): ?>
                                <span class="todo-badge completed">
                                    <i class="fas fa-check"></i> Complétée
                                </span>
                            <?php else: ?>
                                <span class="todo-badge pending">
                                    <i class="fas fa-hourglass-half"></i> En cours
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="todo-actions">
                    <a href="<?php echo BASE_URL; ?>?action=edit&id=<?php echo $todo['id']; ?>" 
                       class="btn btn-sm btn-edit" 
                       title="Modifier">
                        <i class="fas fa-edit"></i>
                    </a>
                    <a href="<?php echo BASE_URL; ?>?action=delete&id=<?php echo $todo['id']; ?>" 
                       class="btn btn-sm btn-delete" 
                       title="Supprimer"
                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette tâche ?');">
                        <i class="fas fa-trash"></i>
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
