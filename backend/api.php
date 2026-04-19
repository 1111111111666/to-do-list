<?php
// api.php - максимально простой обработчик
require_once 'db.php';

$pdo = getConnection();

// Получаем действие из POST или GET
$action = $_POST['action'] ?? $_GET['action'] ?? '';

// ========== ADD ==========
if ($action === 'add') {
    $text = $_POST['text'] ?? '';
    
    if ($text !== '') {
        $stmt = $pdo->prepare("INSERT INTO notes (note_body) VALUES (?)");
        $stmt->execute([$text]);
    }
    

    header('Location: ../frontend/index.php');
}

// ========== TOGGLE ==========
elseif ($action === 'toggle') {
    $id = $_POST['id'] ?? 0;
    
    $stmt = $pdo->prepare("UPDATE notes SET note_status = NOT note_status WHERE note_id = ?");
    $stmt->execute([$id]);
    
    header('Location: ../frontend/index.php');
}

// ========== DELETE ==========
elseif ($action === 'delete') {
    $id = $_POST['id'] ?? 0;
    
    $stmt = $pdo->prepare("DELETE FROM notes WHERE note_id = ?");
    $stmt->execute([$id]);
    
    header('Location: ../frontend/index.php');
}

// ========== Если действие не распознано ==========
else {
    header('Location: ../frontend/index.php');
}