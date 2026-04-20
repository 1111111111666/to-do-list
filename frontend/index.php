<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Todo List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h1>📝 Todo List</h1>
        <div class="page-input">
            <!-- Форма добавления (поле + кнопка Добавить) -->
            <form class="task-form" method="POST" action="../backend/api.php">
                <input type="hidden" name="action" value="add">
                <input type="text" name="text" placeholder="Новая задача..." required>
                <button type="submit">➕ Добавить</button>
            </form>
            
            <!-- Отдельная форма для генерации -->
            <form class="generate-form" method="POST" action="../backend/api.php">
                <input type="hidden" name="action" value="generate">
                <button type="submit" class="generate-btn">✨</button>
            </form>
        </div>
        <hr>
        <!-- Список задач -->
        <div id="task-list">
            <?php
            require_once '../backend/db.php';
            $pdo = getConnection();
            $stmt = $pdo->query("SELECT * FROM notes ORDER BY note_date DESC");
            $notes = $stmt->fetchAll();
            
            foreach ($notes as $note):
                $completedClass = $note['note_status'] ? 'completed' : '';
            ?>
                <div class="task">
                    <form method="POST" action="../backend/api.php" style="display: inline;">
                        <input type="hidden" name="action" value="toggle">
                        <input type="hidden" name="id" value="<?= $note['note_id'] ?>">
                        <button type="submit"><?= $note['note_status'] ? '✅' : '⬜' ?></button>
                    </form>
                    
                    <span style="flex: 1;" class="<?= $completedClass ?>">
                        <?= htmlspecialchars($note['note_body']) ?>
                    </span>
                    
                    <form method="POST" action="../backend/api.php" style="display: inline;">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= $note['note_id'] ?>">
                        <button type="submit">🗑️</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>